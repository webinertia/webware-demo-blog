# webware/webware-demo-blog

A demo blog workload for Webware applications: five joined tables, reads that go through
the message bus, and a dashboard that runs its aggregate queries as coroutines on the
pooled connection.

It exists so an application can benchmark something closer to a real workload than a
single `SELECT COUNT(*)`: a paginated feed with a correlated comment count, a detail page
with comments and related posts, and a dashboard that fans five aggregate queries out at
once and reports both wall clock and per-query time.

## Requirements

| Requirement | Version |
| --- | --- |
| PHP | `~8.4.1 \|\| ~8.5.0 \|\| ~8.6.0` |
| `ext-true_async` | required for the concurrent dashboard |
| `php-db/phpdb` | `0.6.x-dev` |

The dashboard's `?mode=serial` path runs the same five queries one after another, so the
concurrency win is measured in the response rather than asserted.

## Install

```bash
composer require webware/webware-demo-blog
```

## Wire

Register the provider:

```php
use Webware\Demo\Blog\ConfigProvider as DemoBlogConfigProvider;

$aggregator = new ConfigAggregator([
    // ...
    DemoBlogConfigProvider::class,
]);
```

Add `App\Demo` style templates are not used here: the provider registers its own `demo::`
template namespace and its own route provider, so no application changes are needed beyond
the provider entry.

## Seed

The command creates the schema and fills it with 400 authors, 20 tags, 4,000 posts,
24,000 comments and the post-tag rows between them:

```bash
php vendor/bin/webware db:seed --fresh
```

Sizes are options: `--authors=`, `--posts=`, `--comments=`. `--fresh` drops the five tables
first.

## Routes

| Route | Name | What it reads |
| --- | --- | --- |
| `/posts` | `posts.list` | feed join plus a correlated comment count, and the page's tags |
| `/posts/{slug}` | `posts.detail` | post, author, tags, comments, related posts |
| `/dashboard` | `dashboard` | five independent aggregates, concurrently |
| `/dashboard?mode=serial` | `dashboard` | the same five, one after another |

Reads are message-bus queries (`ListPostsQuery`, `PostDetailQuery`, `DashboardQuery`) handled
by query handlers over repositories. Middleware dispatches; page handlers only render.

## Tests

```bash
composer test
composer test-integration
```