<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console\Seed;

use PhpDb\Adapter\Driver\ConnectionInterface;

/** @internal */
final class Schema
{
    public const array TABLES = ['post_tags', 'comments', 'posts', 'tags', 'authors'];

    private const array STATEMENTS = [
        <<<'SQL'
            CREATE TABLE IF NOT EXISTS authors (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                name VARCHAR(120) NOT NULL,
                email VARCHAR(180) NOT NULL,
                bio VARCHAR(255) NOT NULL DEFAULT '',
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY uniq_authors_email (email),
                KEY idx_authors_name (name)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL,
        <<<'SQL'
            CREATE TABLE IF NOT EXISTS tags (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                name VARCHAR(60) NOT NULL,
                slug VARCHAR(60) NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY uniq_tags_name (name),
                UNIQUE KEY uniq_tags_slug (slug)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL,
        <<<'SQL'
            CREATE TABLE IF NOT EXISTS posts (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                author_id INT UNSIGNED NOT NULL,
                slug VARCHAR(180) NOT NULL,
                title VARCHAR(200) NOT NULL,
                excerpt VARCHAR(300) NOT NULL,
                body MEDIUMTEXT NOT NULL,
                status ENUM('draft', 'published') NOT NULL DEFAULT 'published',
                published_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                UNIQUE KEY uniq_posts_slug (slug),
                KEY idx_posts_feed (status, published_at),
                KEY idx_posts_author (author_id),
                CONSTRAINT fk_posts_author FOREIGN KEY (author_id) REFERENCES authors (id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL,
        <<<'SQL'
            CREATE TABLE IF NOT EXISTS comments (
                id INT UNSIGNED NOT NULL AUTO_INCREMENT,
                post_id INT UNSIGNED NOT NULL,
                author_id INT UNSIGNED NOT NULL,
                body VARCHAR(500) NOT NULL,
                created_at DATETIME NOT NULL,
                PRIMARY KEY (id),
                KEY idx_comments_post (post_id, created_at),
                KEY idx_comments_created (created_at),
                CONSTRAINT fk_comments_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
                CONSTRAINT fk_comments_author FOREIGN KEY (author_id) REFERENCES authors (id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL,
        <<<'SQL'
            CREATE TABLE IF NOT EXISTS post_tags (
                post_id INT UNSIGNED NOT NULL,
                tag_id INT UNSIGNED NOT NULL,
                PRIMARY KEY (post_id, tag_id),
                KEY idx_post_tags_tag (tag_id),
                CONSTRAINT fk_post_tags_post FOREIGN KEY (post_id) REFERENCES posts (id) ON DELETE CASCADE,
                CONSTRAINT fk_post_tags_tag FOREIGN KEY (tag_id) REFERENCES tags (id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            SQL,
    ];

    public static function create(ConnectionInterface $connection): void
    {
        foreach (self::STATEMENTS as $statement) {
            $connection->execute($statement);
        }
    }

    public static function drop(ConnectionInterface $connection): void
    {
        foreach (self::TABLES as $table) {
            $connection->execute("DROP TABLE IF EXISTS {$table}");
        }
    }
}
