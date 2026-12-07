-- coffee_corner.sql (versi SQLite)
-- Dihasilkan dari dump MariaDB phpMyAdmin, dikonversi agar kompatibel dengan SQLite.

PRAGMA foreign_keys = ON;
BEGIN TRANSACTION;

-- --------------------------------------------------------
-- Struktur tabel `users` (termasuk kolom role)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "users" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "name" varchar NOT NULL,
  "email" varchar NOT NULL,
  "email_verified_at" datetime,
  "password" varchar NOT NULL,
  "remember_token" varchar,
  "role" varchar NOT NULL DEFAULT 'user',
  "created_at" datetime,
  "updated_at" datetime,
  CONSTRAINT "users_email_unique" UNIQUE ("email")
);

INSERT OR IGNORE INTO "users" ("id", "name", "email", "email_verified_at", "password", "remember_token", "role", "created_at", "updated_at") VALUES
(1, 'Admin', 'admin@kopi.test', NULL, '$2y$12$Vn1vOY6v.naNNqN/73h4FepIDatkWUELVY84nCs5B8z6DjDmUicae', NULL, 'admin', '2026-12-06 01:15:47', '2026-12-06 01:15:47'),
(2, 'Pelanggan', 'user@kopi.test', NULL, '$2y$12$i6BN/3WNYZns7iT9rKXvC.JVgpjRCRW40XCCgXoXNloSHaS2kzPpi', NULL, 'user', '2026-12-06 01:15:48', '2026-12-06 01:15:48'),
(3, 'fahmi', 'fahmi@gmail.com', NULL, '$2y$12$9//E8NAQQ23SiUVcyK2mk.Ao//IWpi372dLeRm8N6UBjOCENY1zgy', NULL, 'user', '2026-12-06 13:09:28', '2026-12-06 13:09:28');

-- --------------------------------------------------------
-- password_reset_tokens
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "password_reset_tokens" (
  "email" varchar PRIMARY KEY NOT NULL,
  "token" varchar NOT NULL,
  "created_at" datetime
);

-- --------------------------------------------------------
-- cache & cache_locks
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "cache" (
  "key" varchar PRIMARY KEY NOT NULL,
  "value" text NOT NULL,
  "expiration" integer NOT NULL
);

CREATE TABLE IF NOT EXISTS "cache_locks" (
  "key" varchar PRIMARY KEY NOT NULL,
  "owner" varchar NOT NULL,
  "expiration" integer NOT NULL
);

-- --------------------------------------------------------
-- jobs, job_batches, failed_jobs
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "jobs" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "queue" varchar NOT NULL,
  "payload" text NOT NULL,
  "attempts" tinyint NOT NULL,
  "reserved_at" integer,
  "available_at" integer NOT NULL,
  "created_at" integer NOT NULL
);
CREATE INDEX IF NOT EXISTS "jobs_queue_index" ON "jobs" ("queue");

CREATE TABLE IF NOT EXISTS "job_batches" (
  "id" varchar PRIMARY KEY NOT NULL,
  "name" varchar NOT NULL,
  "total_jobs" integer NOT NULL,
  "pending_jobs" integer NOT NULL,
  "failed_jobs" integer NOT NULL,
  "failed_job_ids" text NOT NULL,
  "options" text,
  "cancelled_at" integer,
  "created_at" integer NOT NULL,
  "finished_at" integer
);

CREATE TABLE IF NOT EXISTS "failed_jobs" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "uuid" varchar NOT NULL,
  "connection" text NOT NULL,
  "queue" text NOT NULL,
  "payload" text NOT NULL,
  "exception" text NOT NULL,
  "failed_at" datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT "failed_jobs_uuid_unique" UNIQUE ("uuid")
);

-- --------------------------------------------------------
-- sessions
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "sessions" (
  "id" varchar PRIMARY KEY NOT NULL,
  "user_id" integer,
  "ip_address" varchar,
  "user_agent" text,
  "payload" text NOT NULL,
  "last_activity" integer NOT NULL
);
CREATE INDEX IF NOT EXISTS "sessions_user_id_index" ON "sessions" ("user_id");
CREATE INDEX IF NOT EXISTS "sessions_last_activity_index" ON "sessions" ("last_activity");

-- --------------------------------------------------------
-- categories
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "categories" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "name" varchar NOT NULL,
  "created_at" datetime,
  "updated_at" datetime,
  CONSTRAINT "categories_name_unique" UNIQUE ("name")
);

INSERT OR IGNORE INTO "categories" ("id", "name", "created_at", "updated_at") VALUES
(1, 'Kopi', '2026-12-06 01:15:48', '2026-12-06 01:15:48'),
(2, 'Non Kopi', '2026-12-06 01:15:48', '2026-12-06 01:15:48'),
(3, 'Snack', '2026-12-06 01:15:48', '2026-12-06 01:15:48');

-- --------------------------------------------------------
-- menus
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "menus" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "category_id" integer NOT NULL,
  "name" varchar NOT NULL,
  "price" integer NOT NULL,
  "image" varchar,
  "is_available" tinyint NOT NULL DEFAULT 1,
  "created_at" datetime,
  "updated_at" datetime,
  CONSTRAINT "menus_category_id_foreign" FOREIGN KEY ("category_id") REFERENCES "categories" ("id") ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS "menus_category_id_foreign" ON "menus" ("category_id");

INSERT OR IGNORE INTO "menus" ("id", "category_id", "name", "price", "image", "is_available", "created_at", "updated_at") VALUES
(1, 1, 'Espresso', 15000, 'WI0SDMnWOZJvwfVTgjXNyGqC8ciVipxEqAu5l5fZ.jpg', 1, '2026-12-06 01:15:48', '2026-12-06 13:07:10'),
(2, 1, 'Americano', 18000, 'dCjswiyuAbWaqSPonEqDZzsoheqhY7yEpiBagAPm.jpg', 1, '2026-12-06 01:15:48', '2026-12-06 12:57:18'),
(3, 1, 'Cappuccino', 22000, 'SecBwdlUnRjQnlUtCR6TZHadBgOMrDBj6MOrGebB.webp', 1, '2026-12-06 01:15:48', '2026-12-06 12:57:57'),
(4, 1, 'Kopi Susu Gula Aren', 20000, '8AFAKgRpiFgeHX5uNIO4Nk5LJAn6vFYMmlR3eNBq.jpg', 1, '2026-12-06 01:15:48', '2026-12-06 12:58:28'),
(5, 2, 'Matcha Latte', 23000, '5az25k18445KrrD2MSo6tUoDvFjdv2P5o2z37i4N.jpg', 1, '2026-12-06 01:15:48', '2026-12-06 12:58:58'),
(6, 2, 'Cokelat', 20000, 'Hwsm79FoBsQv5sV80MVkHB3Mq4eC4SuLSoh10d7g.jpg', 1, '2026-12-06 01:15:48', '2026-12-06 12:59:30'),
(7, 3, 'Croissant', 18000, 'qgVclIQAnZBzjHhY4UE0xhf9b0MRLvn05pwDd6gR.jpg', 1, '2026-12-06 01:15:48', '2026-12-06 13:04:26'),
(8, 3, 'Kentang Goreng', 15000, 'xFwVZao6H9FftTkpPABNGD9knGOPql1YtfeOHSS8.jpg', 1, '2026-12-06 01:15:48', '2026-12-06 13:07:44'),
(9, 3, 'Mix Platter', 30000, '4denBgUhtPNzFvgjkZdt4iVFVPWSFFGO4GhO3CKw.webp', 1, '2026-12-06 01:18:09', '2026-12-06 12:53:00');

-- --------------------------------------------------------
-- orders (termasuk kolom note)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "orders" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "user_id" integer NOT NULL,
  "table_number" varchar NOT NULL,
  "total" bigint NOT NULL,
  "status" varchar NOT NULL DEFAULT 'menunggu',
  "note" varchar,
  "created_at" datetime,
  "updated_at" datetime,
  CONSTRAINT "orders_user_id_foreign" FOREIGN KEY ("user_id") REFERENCES "users" ("id") ON DELETE CASCADE
);
CREATE INDEX IF NOT EXISTS "orders_user_id_foreign" ON "orders" ("user_id");

INSERT OR IGNORE INTO "orders" ("id", "user_id", "table_number", "total", "status", "note", "created_at", "updated_at") VALUES
(1, 3, '12', 83000, 'selesai', NULL, '2026-12-06 13:10:36', '2026-12-06 13:18:34');

-- --------------------------------------------------------
-- order_items
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "order_items" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "order_id" integer NOT NULL,
  "menu_id" integer,
  "menu_name" varchar NOT NULL,
  "price" integer NOT NULL,
  "qty" integer NOT NULL,
  "created_at" datetime,
  "updated_at" datetime,
  CONSTRAINT "order_items_order_id_foreign" FOREIGN KEY ("order_id") REFERENCES "orders" ("id") ON DELETE CASCADE,
  CONSTRAINT "order_items_menu_id_foreign" FOREIGN KEY ("menu_id") REFERENCES "menus" ("id") ON DELETE SET NULL
);
CREATE INDEX IF NOT EXISTS "order_items_order_id_foreign" ON "order_items" ("order_id");
CREATE INDEX IF NOT EXISTS "order_items_menu_id_foreign" ON "order_items" ("menu_id");

INSERT OR IGNORE INTO "order_items" ("id", "order_id", "menu_id", "menu_name", "price", "qty", "created_at", "updated_at") VALUES
(1, 1, 2, 'Americano', 18000, 1, '2026-12-06 13:10:36', '2026-12-06 13:10:36'),
(2, 1, 4, 'Kopi Susu Gula Aren', 20000, 1, '2026-12-06 13:10:36', '2026-12-06 13:10:36'),
(3, 1, 8, 'Kentang Goreng', 15000, 1, '2026-12-06 13:10:36', '2026-12-06 13:10:36'),
(4, 1, 9, 'Mix Platter', 30000, 1, '2026-12-06 13:10:36', '2026-12-06 13:10:36');

-- --------------------------------------------------------
-- migrations (agar `php artisan migrate` tidak error / mengulang)
-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS "migrations" (
  "id" integer PRIMARY KEY AUTOINCREMENT NOT NULL,
  "migration" varchar NOT NULL,
  "batch" integer NOT NULL
);

INSERT OR IGNORE INTO "migrations" ("id", "migration", "batch") VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_01_000001_add_role_to_users_table', 1),
(5, '2026_01_01_000002_create_coffee_tables', 1),
(6, '2026_01_01_000003_add_note_to_orders_table', 2);

COMMIT;