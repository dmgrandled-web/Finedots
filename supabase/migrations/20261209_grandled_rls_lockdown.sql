-- Grand LED quote tool: lock customer leads to staff, admin-only for destructive ops.
-- Project: mhllntensfnnmjjohixe. Review before running. Runs as one transaction.
--
-- Before:  anon (anyone holding the public key in config.js) can SELECT every quote,
--          and can read the "engineers" catalog row (staff phones + passwords).
--          Any signed-in account gets full read/write/delete on all three tables.
-- After:   public CPQ can only submit a new quote and read prices.
--          Only accounts listed in public.staff can see or edit leads.
--          Only staff with role 'admin' can delete quotes or change catalog/prices.

begin;

-- 1. Staff allowlist ------------------------------------------------------
create table if not exists public.staff (
  user_id    uuid primary key references auth.users(id) on delete cascade,
  role       text not null check (role in ('admin','sales')),
  created_at timestamptz not null default now()
);
alter table public.staff enable row level security;
revoke all on public.staff from anon, authenticated;
grant select on public.staff to authenticated;
drop policy if exists staff_self_read on public.staff;
create policy staff_self_read on public.staff for select to authenticated
  using (user_id = (select auth.uid()));
-- (managed from the Supabase dashboard / SQL editor only)

insert into public.staff (user_id, role)
select id, 'admin' from auth.users where email = 'admin@finedots.in'
on conflict (user_id) do update set role = excluded.role;
insert into public.staff (user_id, role)
select id, 'sales' from auth.users where email = 'sales@finedots.in'
on conflict (user_id) do nothing;

-- helpers (security definer so policies can read staff without recursion)
create or replace function public.is_staff() returns boolean
  language sql stable security definer set search_path = '' as $$
  select exists (select 1 from public.staff where user_id = auth.uid());
$$;
create or replace function public.is_admin() returns boolean
  language sql stable security definer set search_path = '' as $$
  select exists (select 1 from public.staff where user_id = auth.uid() and role = 'admin');
$$;
revoke execute on function public.is_staff(), public.is_admin() from public, anon;
grant  execute on function public.is_staff(), public.is_admin() to authenticated;

-- 2. quotes ---------------------------------------------------------------
alter table public.quotes enable row level security;
revoke all on public.quotes from anon, authenticated;
grant insert on public.quotes to anon, authenticated;
grant select, update, delete on public.quotes to authenticated;

drop policy if exists "quotes read"         on public.quotes;  -- the live leak
drop policy if exists quotes_public_insert  on public.quotes;
drop policy if exists quotes_staff_read     on public.quotes;
drop policy if exists quotes_staff_write    on public.quotes;
drop policy if exists quotes_staff_delete   on public.quotes;

create policy quotes_public_insert on public.quotes for insert to anon, authenticated
  with check (status = 'New' and assigned_to is null);
create policy quotes_staff_read   on public.quotes for select to authenticated
  using ((select public.is_staff()));
create policy quotes_staff_update on public.quotes for update to authenticated
  using ((select public.is_staff())) with check ((select public.is_staff()));
create policy quotes_admin_delete on public.quotes for delete to authenticated
  using ((select public.is_admin()));

-- 3. activity (staff audit log; the public CPQ never writes here) ---------
alter table public.activity enable row level security;
revoke all on public.activity from anon, authenticated;
grant select, insert, delete on public.activity to authenticated;

drop policy if exists activity_public_insert on public.activity;
drop policy if exists activity_staff_all     on public.activity;
drop policy if exists activity_staff_read    on public.activity;

create policy activity_staff_read   on public.activity for select to authenticated
  using ((select public.is_staff()));
create policy activity_staff_insert on public.activity for insert to authenticated
  with check ((select public.is_staff()));
create policy activity_admin_delete on public.activity for delete to authenticated
  using ((select public.is_admin()));

-- 4. catalog (prices public, staff list private, edits admin-only) --------
alter table public.catalog enable row level security;
revoke all on public.catalog from anon, authenticated;
grant select on public.catalog to anon;
grant select, insert, update, delete on public.catalog to authenticated;

drop policy if exists catalog_public_read  on public.catalog;
drop policy if exists catalog_staff_write  on public.catalog;

create policy catalog_public_read on public.catalog for select to anon
  using (id <> 'engineers');
create policy catalog_staff_read  on public.catalog for select to authenticated
  using (id <> 'engineers' or (select public.is_staff()));
create policy catalog_admin_insert on public.catalog for insert to authenticated
  with check ((select public.is_admin()));
create policy catalog_admin_update on public.catalog for update to authenticated
  using ((select public.is_admin())) with check ((select public.is_admin()));
create policy catalog_admin_delete on public.catalog for delete to authenticated
  using ((select public.is_admin()));

-- 5. advisor fix ----------------------------------------------------------
alter function public.touch_updated_at() set search_path = '';

notify pgrst, 'reload schema';
commit;

-- Rollback plan: re-run fix-final-secure.sql's grants, or restore the old
-- policies (all names above). No rows are changed or deleted by this script.
