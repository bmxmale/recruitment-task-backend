<?php

declare(strict_types=1);

use App\Ticket\CategoryPathTrait;
use PHPUnit\Framework\TestCase;

final class CategoryPathTest extends TestCase
{
    private const CATEGORIES = [
        ['id' => 1, 'name' => 'Archive', 'children' => []],
        [
            'id' => 2,
            'name' => 'Product',
            'children' => [
                ['id' => 3, 'name' => 'Devices', 'children' => []],
                [
                    'id' => 4,
                    'name' => 'Accounts',
                    'children' => [
                        [
                            'id' => 5,
                            'name' => 'Access',
                            'children' => [
                                ['id' => 6, 'name' => 'Permissions', 'children' => []],
                            ],
                        ],
                    ],
                ],
            ],
        ],
    ];

    public function testFindsPathThroughLaterSiblingsAtArbitraryDepth(): void
    {
        self::assertSame('Product > Accounts > Access > Permissions', $this->path(6));
    }

    public function testRootPathHasNoSeparator(): void
    {
        self::assertSame('Archive', $this->path(1));
    }

    public function testUnknownCategoryThrowsAnExceptionWithTheId(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessageMatches('/\b99\b/');

        $this->path(99);
    }

    private function path(int $id): string
    {
        $finder = new class {
            use CategoryPathTrait {
                categoryPath as public find;
            }
        };

        return $finder->find(self::CATEGORIES, $id);
    }
}
