CREATE TABLE public.portal_employees (
  id text PRIMARY KEY,
  name text NOT NULL DEFAULT '',
  email text UNIQUE,
  mobile text,
  department text,
  designation text,
  role_name text,
  manager_id text,
  emp_type text NOT NULL DEFAULT 'fulltime',
  dob date,
  doj date,
  active boolean NOT NULL DEFAULT true,
  doc jsonb NOT NULL DEFAULT '{}'::jsonb,
  version integer NOT NULL DEFAULT 1,
  updated_at bigint NOT NULL DEFAULT 0,
  updated_by text,
  deleted_at bigint
);
CREATE INDEX ix_pemp_mgr ON public.portal_employees(manager_id);
CREATE INDEX ix_pemp_upd ON public.portal_employees(updated_at);
CREATE INDEX ix_pemp_mobile ON public.portal_employees(mobile);

CREATE TABLE public.portal_managers (
  mid text PRIMARY KEY,
  name text NOT NULL DEFAULT '',
  email text UNIQUE,
  dept text,
  team jsonb NOT NULL DEFAULT '[]'::jsonb,
  active boolean NOT NULL DEFAULT true,
  version integer NOT NULL DEFAULT 1,
  updated_at bigint NOT NULL DEFAULT 0
);

CREATE TABLE public.portal_settings (
  skey text PRIMARY KEY,
  doc jsonb NOT NULL DEFAULT '{}'::jsonb,
  version integer NOT NULL DEFAULT 1,
  updated_at bigint NOT NULL DEFAULT 0,
  updated_by text
);

CREATE TABLE public.portal_users (
  uid text PRIMARY KEY,
  role text NOT NULL,
  ref_id text,
  emp_id text UNIQUE,
  email text,
  mobile text,
  active boolean NOT NULL DEFAULT true,
  last_login bigint,
  created_at bigint NOT NULL DEFAULT 0
);
CREATE INDEX ix_pusers_email ON public.portal_users(email);
CREATE INDEX ix_pusers_mobile ON public.portal_users(mobile);

CREATE TABLE public.portal_sessions (
  token_hash text PRIMARY KEY,
  uid text NOT NULL,
  role text NOT NULL,
  ref_id text,
  csrf text NOT NULL,
  created_at bigint NOT NULL,
  last_seen bigint NOT NULL,
  expires_at bigint NOT NULL,
  ip text,
  ua text
);
CREATE INDEX ix_psess_uid ON public.portal_sessions(uid);

CREATE TABLE public.portal_otp_requests (
  id bigserial PRIMARY KEY,
  identifier text NOT NULL,
  purpose text NOT NULL DEFAULT 'login',
  attempts integer NOT NULL DEFAULT 0,
  consumed boolean NOT NULL DEFAULT false,
  last_sent_at bigint NOT NULL DEFAULT 0,
  expires_at bigint NOT NULL,
  created_at bigint NOT NULL,
  ip text
);
CREATE INDEX ix_potp_id ON public.portal_otp_requests(identifier, purpose, consumed);

CREATE TABLE public.portal_audit_log (
  id bigserial PRIMARY KEY,
  ts bigint NOT NULL,
  uid text,
  role text,
  action text NOT NULL,
  target text,
  detail jsonb,
  ip text
);

GRANT ALL ON public.portal_employees TO service_role;
GRANT ALL ON public.portal_managers TO service_role;
GRANT ALL ON public.portal_settings TO service_role;
GRANT ALL ON public.portal_users TO service_role;
GRANT ALL ON public.portal_sessions TO service_role;
GRANT ALL ON public.portal_otp_requests TO service_role;
GRANT ALL ON public.portal_audit_log TO service_role;
GRANT USAGE, SELECT ON SEQUENCE public.portal_otp_requests_id_seq TO service_role;
GRANT USAGE, SELECT ON SEQUENCE public.portal_audit_log_id_seq TO service_role;

ALTER TABLE public.portal_employees ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.portal_managers ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.portal_settings ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.portal_users ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.portal_sessions ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.portal_otp_requests ENABLE ROW LEVEL SECURITY;
ALTER TABLE public.portal_audit_log ENABLE ROW LEVEL SECURITY;