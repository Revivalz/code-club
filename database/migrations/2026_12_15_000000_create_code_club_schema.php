<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The supplied PostgreSQL schema, unchanged except for one addition:
 * members.password_hash (members have to log in, the original schema had no password column).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared(<<<'SQL'
CREATE TABLE admins (
    admin_id      SERIAL PRIMARY KEY,
    full_name     VARCHAR(100) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    password_hash TEXT NOT NULL,
    role          VARCHAR(20) NOT NULL DEFAULT 'editor'
                  CHECK (role IN ('superadmin', 'editor', 'viewer')),
    created_at    TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE members (
    member_id     SERIAL PRIMARY KEY,
    first_name    VARCHAR(60) NOT NULL,
    last_name     VARCHAR(60) NOT NULL,
    email         VARCHAR(150) NOT NULL UNIQUE,
    phone         VARCHAR(30),
    password_hash TEXT NOT NULL,
    joined_on     DATE NOT NULL DEFAULT CURRENT_DATE,
    is_active     BOOLEAN NOT NULL DEFAULT TRUE
);

CREATE TABLE events (
    event_id      SERIAL PRIMARY KEY,
    title         VARCHAR(150) NOT NULL,
    description   TEXT,
    location      VARCHAR(150),
    starts_at     TIMESTAMPTZ NOT NULL,
    max_seats     INT NOT NULL CHECK (max_seats > 0),
    created_by    INT REFERENCES admins(admin_id) ON DELETE SET NULL,
    created_at    TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE registrations (
    registration_id SERIAL PRIMARY KEY,
    member_id       INT NOT NULL REFERENCES members(member_id) ON DELETE CASCADE,
    event_id        INT NOT NULL REFERENCES events(event_id) ON DELETE CASCADE,
    registered_at   TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    UNIQUE (member_id, event_id)
);

CREATE INDEX idx_reg_event  ON registrations(event_id);
CREATE INDEX idx_reg_member ON registrations(member_id);

CREATE OR REPLACE FUNCTION check_seat_limit() RETURNS TRIGGER AS $$
DECLARE
    seats_max   INT;
    seats_taken INT;
BEGIN
    SELECT max_seats INTO seats_max
    FROM events WHERE event_id = NEW.event_id FOR UPDATE;

    SELECT COUNT(*) INTO seats_taken
    FROM registrations WHERE event_id = NEW.event_id;

    IF seats_taken >= seats_max THEN
        RAISE EXCEPTION 'Event % is full', NEW.event_id;
    END IF;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

CREATE TRIGGER trg_seat_limit
BEFORE INSERT ON registrations
FOR EACH ROW EXECUTE FUNCTION check_seat_limit();

CREATE VIEW event_availability AS
SELECT e.event_id, e.title, e.starts_at, e.max_seats,
       COUNT(r.registration_id)               AS taken,
       e.max_seats - COUNT(r.registration_id) AS free_seats
FROM events e
LEFT JOIN registrations r ON r.event_id = e.event_id
GROUP BY e.event_id;
SQL);
    }

    public function down(): void
    {
        DB::unprepared(<<<'SQL'
DROP VIEW IF EXISTS event_availability;
DROP TABLE IF EXISTS registrations;
DROP TABLE IF EXISTS events;
DROP TABLE IF EXISTS members;
DROP TABLE IF EXISTS admins;
DROP FUNCTION IF EXISTS check_seat_limit();
SQL);
    }
};
