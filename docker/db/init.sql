CREATE TABLE users (
    id             INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    username       VARCHAR(20)  NOT NULL UNIQUE,
    email          VARCHAR(255) NOT NULL UNIQUE,
    password       TEXT         NOT NULL,
    confirmed      BOOLEAN      NOT NULL DEFAULT false,
    confirm_token  VARCHAR(64),
    reset_token    VARCHAR(64),
    reset_expires  TIMESTAMP,
    notify_comments BOOLEAN     NOT NULL DEFAULT true,
    created_at     TIMESTAMP    NOT NULL DEFAULT NOW()
);

CREATE TABLE images (
    id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    user_id     INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    filename    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT NOW()
);

CREATE TABLE likes (
    id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    image_id    INTEGER NOT NULL REFERENCES images(id) ON DELETE CASCADE,
    user_id     INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    created_at  TIMESTAMP NOT NULL DEFAULT NOW(),
    UNIQUE (user_id, image_id)
);

CREATE TABLE comments (
    id          INTEGER GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    image_id    INTEGER NOT NULL REFERENCES images(id) ON DELETE CASCADE,
    user_id     INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
    content     VARCHAR(200) NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT NOW()
);