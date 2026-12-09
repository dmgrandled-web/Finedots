-- FINAL fix. The CPQ now does a PLAIN insert with return=minimal, so anon
-- needs ONLY the INSERT privilege — no SELECT, no UPDATE. Leads stay private.

-- ---- quotes ----
alter table quotes disable row level security;   -- base grants control access
revoke all on quotes from anon;
grant insert on quotes to anon;                  -- CPQ may submit; cannot read
grant all    on quotes to authenticated;         -- staff: full access

-- ---- activity ----
alter table activity disable row level security;
revoke all on activity from anon;
grant insert on activity to anon;
grant all    on activity to authenticated;

-- ---- catalog ----
alter table catalog disable row level security;
revoke all on catalog from anon;
grant select on catalog to anon;                 -- CPQ reads prices/models
grant all    on catalog to authenticated;        -- staff edits

grant usage on schema public to anon, authenticated;

-- refresh the REST layer so the grants take effect immediately
notify pgrst, 'reload schema';

-- prove the exact CPQ path works: anon plain insert, no return
set local role anon;
insert into quotes (id, lead, displays, totals, status)
values ('FINAL-TEST', '{"name":"Final"}'::jsonb, '[]'::jsonb, '{}'::jsonb, 'New');
reset role;

-- clean every test row
delete from quotes where id like 'ANON-TEST%' or id like 'TEST-%' or id = 'FINAL-TEST';
