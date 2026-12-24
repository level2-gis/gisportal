--gisapp upgrade script v34

INSERT INTO settings (version, date) VALUES (35, now());

ALTER TABLE public.users_roles
    ADD COLUMN IF NOT EXISTS is_paid boolean NOT NULL DEFAULT false,
    ADD COLUMN IF NOT EXISTS customer_ref text;
