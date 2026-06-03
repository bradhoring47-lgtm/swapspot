
-- Admin Roles
CREATE TABLE admin_roles (
    role_id     INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    role_name   VARCHAR(50)     NOT NULL,
    description VARCHAR(255)    DEFAULT NULL,
    PRIMARY KEY (role_id),
    UNIQUE KEY uq_role_name (role_name)
);

INSERT INTO admin_roles (role_name, description) VALUES
    ('Super Admin', 'Full access to all platform features and settings'),
    ('Moderator',   'Can manage listings and review reports'),
    ('Support',     'Can view users and handle support tickets');

-- Users
CREATE TABLE users (
    user_id       INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    email         VARCHAR(255)    NOT NULL,
    password_hash VARCHAR(255)    NOT NULL,
    full_name     VARCHAR(150)    NOT NULL,
    phone         VARCHAR(20)     DEFAULT NULL,
    location      VARCHAR(150)    DEFAULT NULL,
    avatar_url    VARCHAR(500)    DEFAULT NULL,
    user_type     ENUM('buyer','seller','admin') NOT NULL DEFAULT 'buyer',
    status        ENUM('active','suspended','banned') NOT NULL DEFAULT 'active',
    role_id       INT UNSIGNED    DEFAULT NULL,
    created_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id),
    UNIQUE KEY uq_email (email),
    CONSTRAINT fk_user_role FOREIGN KEY (role_id) REFERENCES admin_roles (role_id)
        ON UPDATE CASCADE ON DELETE SET NULL
);

-- Categories
CREATE TABLE categories (
    cat_id        INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    parent_cat_id INT UNSIGNED    DEFAULT NULL,
    cat_name      VARCHAR(100)    NOT NULL,
    icon_url      VARCHAR(500)    DEFAULT NULL,
    PRIMARY KEY (cat_id),
    UNIQUE KEY uq_cat_name (cat_name),
    CONSTRAINT fk_parent_cat FOREIGN KEY (parent_cat_id) REFERENCES categories (cat_id)
        ON UPDATE CASCADE ON DELETE SET NULL
);

INSERT INTO categories (cat_name) VALUES
    ('Electronics'), ('Clothing & Shoes'), ('Furniture'), ('Books'),
    ('Vehicles'), ('Sports & Outdoors'), ('Toys & Games'), ('Other');

-- Listings
CREATE TABLE listings (
    listing_id   INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    seller_id    INT UNSIGNED    NOT NULL,
    cat_id       INT UNSIGNED    NOT NULL,
    title        VARCHAR(200)    NOT NULL,
    description  TEXT            DEFAULT NULL,
    price        DECIMAL(10,2)   NOT NULL,
    price_type   ENUM('fixed','negotiable','free') NOT NULL DEFAULT 'fixed',
    `condition`  ENUM('new','like_new','good','fair','poor') NOT NULL,
    status       ENUM('active','sold','deleted','flagged') NOT NULL DEFAULT 'active',
    created_at   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at   TIMESTAMP       NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (listing_id),
    CONSTRAINT fk_listing_seller FOREIGN KEY (seller_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_listing_cat FOREIGN KEY (cat_id) REFERENCES categories (cat_id)
        ON UPDATE CASCADE ON DELETE RESTRICT
);

-- Listing Images
CREATE TABLE listing_images (
    img_id      INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    listing_id  INT UNSIGNED    NOT NULL,
    img_url     VARCHAR(500)    NOT NULL,
    sort_order  TINYINT         NOT NULL DEFAULT 1,
    PRIMARY KEY (img_id),
    CONSTRAINT fk_img_listing FOREIGN KEY (listing_id) REFERENCES listings (listing_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- Messages
CREATE TABLE messages (
    msg_id      INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    listing_id  INT UNSIGNED    NOT NULL,
    sender_id   INT UNSIGNED    NOT NULL,
    receiver_id INT UNSIGNED    NOT NULL,
    content     TEXT            NOT NULL,
    is_read     TINYINT(1)      NOT NULL DEFAULT 0,
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (msg_id),
    CONSTRAINT fk_msg_listing  FOREIGN KEY (listing_id)  REFERENCES listings (listing_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_msg_sender   FOREIGN KEY (sender_id)   REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_msg_receiver FOREIGN KEY (receiver_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- Reports
CREATE TABLE reports (
    report_id   INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    reporter_id INT UNSIGNED    NOT NULL,
    listing_id  INT UNSIGNED    NOT NULL,
    reason      VARCHAR(100)    NOT NULL,
    description TEXT            DEFAULT NULL,
    status      ENUM('pending','reviewed','resolved') NOT NULL DEFAULT 'pending',
    created_at  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (report_id),
    CONSTRAINT fk_report_user    FOREIGN KEY (reporter_id) REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_report_listing FOREIGN KEY (listing_id)  REFERENCES listings (listing_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);

-- Watchlist
CREATE TABLE watchlist (
    watch_id    INT UNSIGNED    NOT NULL AUTO_INCREMENT,
    user_id     INT UNSIGNED    NOT NULL,
    listing_id  INT UNSIGNED    NOT NULL,
    added_at    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (watch_id),
    UNIQUE KEY uq_watch (user_id, listing_id),
    CONSTRAINT fk_watch_user    FOREIGN KEY (user_id)    REFERENCES users (user_id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_watch_listing FOREIGN KEY (listing_id) REFERENCES listings (listing_id)
        ON UPDATE CASCADE ON DELETE CASCADE
);
