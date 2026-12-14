<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\ViewHelpers;

use GeorgRinger\News\ViewHelpers\Category\CountViewHelper as CategoryCountViewHelper;
use GeorgRinger\News\ViewHelpers\Tag\CountViewHelper as TagCountViewHelper;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Fluid\Core\Rendering\RenderingContextFactory;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class CountViewHelperTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = ['typo3conf/ext/news'];
    protected array $coreExtensionsToLoad = ['fluid'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tx_news_fe_group_counts.csv');
    }

    #[IgnoreDeprecations]
    #[Test]
    public function categoryCountIgnoresRecordsRestrictedToFrontendGroup(): void
    {
        self::assertSame(1, (int)CategoryCountViewHelper::renderStatic(['categoryUid' => 1], static fn() => '', $this->get(RenderingContextFactory::class)->create()));
    }

    #[IgnoreDeprecations]
    #[Test]
    public function tagCountIgnoresRecordsRestrictedToFrontendGroup(): void
    {
        self::assertSame(1, (int)TagCountViewHelper::renderStatic(['tagUid' => 1], static fn() => '', $this->get(RenderingContextFactory::class)->create()));
    }
}
