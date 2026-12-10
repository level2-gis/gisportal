--gisapp upgrade script v33

INSERT INTO settings (version, date) VALUES (34, now());

-- Modules a user has switched off. The user role stays untouched (state, expiry and project access are kept),
-- the module is just not offered or opened until the row is removed.
CREATE TABLE user_modules_disabled (
	user_id integer NOT NULL REFERENCES users(user_id) ON DELETE CASCADE,
	module_id integer NOT NULL REFERENCES client_modules(id) ON DELETE CASCADE,
	disabled_at timestamp without time zone NOT NULL DEFAULT now(),
	PRIMARY KEY (user_id, module_id)
);
