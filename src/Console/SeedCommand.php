<?php

declare(strict_types=1);

namespace Webware\Demo\Blog\Console;

use Override;
use PhpDb\Adapter\AdapterInterface;
use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Exception\InvalidArgumentException;
use Symfony\Component\Console\Exception\LogicException;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Input\InputOption;
use Symfony\Component\Console\Output\OutputInterface;
use Throwable;
use Webware\Demo\Blog\Console\Seed\AuthorSeeder;
use Webware\Demo\Blog\Console\Seed\CommentSeeder;
use Webware\Demo\Blog\Console\Seed\Inserter;
use Webware\Demo\Blog\Console\Seed\PostSeeder;
use Webware\Demo\Blog\Console\Seed\PostTagSeeder;
use Webware\Demo\Blog\Console\Seed\Schema;
use Webware\Demo\Blog\Console\Seed\TagSeeder;
use Webware\Demo\Blog\Console\Seed\Words;

use function count;
use function hrtime;
use function is_numeric;
use function mt_srand;
use function number_format;
use function time;

/**
 * Creates and fills the demo dataset.
 *
 * The sizes are large enough that the feed, the detail page and the dashboard run real
 * joins and aggregates rather than reading a handful of rows.
 */
#[AsCommand(name: 'db:seed', description: 'Create and fill the demo dataset.')]
final class SeedCommand extends Command
{
    private const int DEFAULT_AUTHORS = 400;

    private const int DEFAULT_POSTS = 4_000;

    private const int DEFAULT_COMMENTS = 24_000;

    /** @throws LogicException */
    public function __construct(
        private readonly AdapterInterface $adapter,
    ) {
        parent::__construct();
    }

    private static function positive(mixed $option, int $fallback): int
    {
        return is_numeric($option) && (int) $option > 0 ? (int) $option : $fallback;
    }

    /** @throws InvalidArgumentException */
    #[Override]
    protected function configure(): void
    {
        $this
            ->addOption('fresh', null, InputOption::VALUE_NONE, 'Drop the demo tables first.')
            ->addOption(
                'authors',
                null,
                InputOption::VALUE_REQUIRED,
                'Authors to create.',
                (string) self::DEFAULT_AUTHORS,
            )
            ->addOption('posts', null, InputOption::VALUE_REQUIRED, 'Posts to create.', (string) self::DEFAULT_POSTS)
            ->addOption(
                'comments',
                null,
                InputOption::VALUE_REQUIRED,
                'Comments to create.',
                (string) self::DEFAULT_COMMENTS,
            );
    }

    /**
     * @throws InvalidArgumentException
     * @throws Throwable
     */
    #[Override]
    protected function execute(InputInterface $input, OutputInterface $output): int
    {
        $authors = self::positive(
            option  : $input->getOption('authors'),
            fallback: self::DEFAULT_AUTHORS,
        );
        $posts = self::positive(
            option  : $input->getOption('posts'),
            fallback: self::DEFAULT_POSTS,
        );
        $comments = self::positive(
            option  : $input->getOption('comments'),
            fallback: self::DEFAULT_COMMENTS,
        );

        $connection = $this->adapter->getDriver()->getConnection();
        $startedAt  = hrtime(true);

        if (true === $input->getOption('fresh')) {
            $output->writeln('<comment>Dropping the demo tables</comment>');
            Schema::drop(
                connection: $connection,
            );
        }

        Schema::create(
            connection: $connection,
        );
        $connection->beginTransaction();

        try {
            mt_srand(
                seed: 20_261_213,
            );

            $now      = time();
            $inserter = new Inserter(
                adapter: $this->adapter,
            );

            $counts = [
                'authors'   => new AuthorSeeder()->seed(
                    inserter: $inserter,
                    count   : $authors,
                    now     : $now,
                ),
                'tags'      => new TagSeeder()->seed(
                    inserter: $inserter,
                ),
                'posts'     => new PostSeeder()->seed(
                    inserter: $inserter,
                    count   : $posts,
                    authors : $authors,
                    now     : $now,
                ),
                'post_tags' => new PostTagSeeder()->seed(
                    inserter: $inserter,
                    posts   : $posts,
                    tags    : count(Words::TAGS),
                ),
                'comments'  => new CommentSeeder()->seed(
                    inserter: $inserter,
                    count   : $comments,
                    posts   : $posts,
                    authors : $authors,
                    now     : $now,
                ),
            ];

            $connection->commit();
        } catch (Throwable $exception) {
            $connection->rollback();

            throw $exception;
        }

        foreach ($counts as $table => $count) {
            $output->writeln(
                '<info>'
                    . $table
                    . ': '
                    . number_format(
                        num: $count,
                    )
                    . '</info>',
            );
        }

        $elapsed = (hrtime(true) - $startedAt) / 1_000_000;
        $output->writeln(
            '<info>Seeded in '
                . number_format(
                    num     : $elapsed,
                    decimals: 2,
                )
                . ' ms</info>',
        );

        return Command::SUCCESS;
    }
}
