<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\Configuration;

use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Information\Typo3Version;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class PluginRegistrationTest extends FunctionalTestCase
{
    protected array $coreExtensionsToLoad = ['install'];
    protected array $testExtensionsToLoad = ['typo3conf/ext/news'];

    #[Test]
    public function pluginsKeepTheirFlexFormsAndSearchConfiguration(): void
    {
        self::assertSame('tx_news_domain_model_news', $GLOBALS['TYPO3_CONF_VARS']['SYS']['livesearch']['news']);
        self::assertSame('tx_news_domain_model_tag', $GLOBALS['TYPO3_CONF_VARS']['SYS']['livesearch']['newstag']);
        self::assertSame('uid,title,tstamp,sorting', $GLOBALS['TYPO3_CONF_VARS']['EXT']['news']['orderByCategory']);

        $content = $GLOBALS['TCA']['tt_content'];
        foreach (['news_pi1' => 'news_list', 'news_newsliststicky' => 'news_list', 'news_newssearchresult' => 'news_list', 'news_newsdetail' => 'news_detail'] as $type => $file) {
            $configuration = $content['types'][$type];
            self::assertSame(1, substr_count($configuration['showitem'], 'pi_flexform'));
            $structure = (new Typo3Version())->getMajorVersion() >= 14
                ? $configuration['columnsOverrides']['pi_flexform']['config']['ds']
                : $content['columns']['pi_flexform']['config']['ds']['*,' . $type];
            self::assertSame('FILE:EXT:news/Configuration/FlexForms/flexform_' . $file . '.xml', $structure);
        }
    }
}
