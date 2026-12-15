<?php

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\Tests\Functional\ViewHelpers;

use DateTime;
use GeorgRinger\News\Domain\Model\News;
use GeorgRinger\News\ViewHelpers\SimplePrevNextViewHelper;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\MockObject\MockObject;
use TYPO3\CMS\Core\Context\Context;
use TYPO3\CMS\Core\Context\LanguageAspect;
use TYPO3\CMS\Core\Context\VisibilityAspect;
use TYPO3\CMS\Core\Database\Connection;
use TYPO3\CMS\Core\Database\ConnectionPool;
use TYPO3\CMS\Core\Utility\GeneralUtility;
use TYPO3\TestingFramework\Core\AccessibleObjectInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

class SimplePrevNextViewHelperTest extends FunctionalTestCase
{
    /** @var SimplePrevNextViewHelper|MockObject|AccessibleObjectInterface */
    protected $mockedViewHelper;

    /** @var News */
    protected $news;

    protected array $testExtensionsToLoad = ['typo3conf/ext/news'];
    protected array $coreExtensionsToLoad = ['extbase', 'fluid'];

    public function setUp(): void
    {
        parent::setUp();
        $this->mockedViewHelper = $this->getAccessibleMock(SimplePrevNextViewHelper::class, null, [], '', true, true);

        $this->news = new News();
        $this->news->_setProperty('uid', 123);
        $this->news->setPid(9);

        $this->importCSVDataSet(__DIR__ . '/../Fixtures/tx_news_domain_model_news.csv');
    }

    #[Test]
    #[IgnoreDeprecations]
    public function allNeighboursCanBeFound(): void
    {
        $this->setDate(1396035186);
        $actual = $this->mockedViewHelper->_call('getNeighbours', $this->news, '', 'datetime');

        $exp = [
            'prev' => $this->getRow(102),
            'next' => $this->getRow(104),
        ];
        self::assertEquals($exp, $actual);
    }

    #[Test]
    public function nextNeighbourCanBeFound(): void
    {
        $this->setDate(1395516730);

        $actual = $this->mockedViewHelper->_call('getNeighbours', $this->news, '', 'datetime');

        $exp = [
            'next' => $this->getRow(102),
        ];
        self::assertEquals($exp, $actual);
    }

    #[Test]
    public function previousNeighbourCanBeFound(): void
    {
        $this->setDate(1396640035);
        $actual = $this->mockedViewHelper->_call('getNeighbours', $this->news, '', 'datetime');
        $exp = [
            'prev' => $this->getRow(105),
        ];
        self::assertEquals($exp, $actual);
    }

    #[Test]
    public function hiddenNeighbourCanBeLoadedInPreviewOnly(): void
    {
        $this->get(ConnectionPool::class)
            ->getConnectionForTable('tx_news_domain_model_news')
            ->update('tx_news_domain_model_news', ['hidden' => 1], ['uid' => 102]);
        $this->setDate(1396035186);
        $public = $this->mockedViewHelper->_call('getNeighbours', $this->news, '', 'datetime');
        self::assertNotSame(102, (int)($public['prev']['uid'] ?? 0));

        $this->get(Context::class)->setAspect('visibility', new VisibilityAspect(false, true));
        $preview = $this->mockedViewHelper->_call('getNeighbours', $this->news, '', 'datetime');
        self::assertSame(102, (int)$preview['prev']['uid']);
        self::assertSame($preview['prev'], $this->mockedViewHelper->_call('getRawRecord', 102));
    }

    #[Test]
    public function missingNeighbourIsSkippedBeforeLanguageOverlay(): void
    {
        $this->get(Context::class)->setAspect('language', new LanguageAspect(1, 1));
        self::assertNull($this->mockedViewHelper->_call('getObject', 0));
    }

    #[Test]
    public function neighboursRestrictedToFrontendGroupAreSkipped(): void
    {
        GeneralUtility::makeInstance(ConnectionPool::class)
            ->getConnectionForTable('tx_news_domain_model_news')
            ->update('tx_news_domain_model_news', ['fe_group' => '5'], ['uid' => 102]);
        $this->setDate(1396035186);

        $actual = $this->mockedViewHelper->_call('getNeighbours', $this->news, '', 'datetime');

        self::assertNotSame(102, (int)($actual['prev']['uid'] ?? 0));
    }

    /**
     * @param int $timestamp
     */
    protected function setDate($timestamp): void
    {
        $date = new DateTime();
        $date->setTimestamp($timestamp);
        $this->news->_setProperty('datetime', $date);
    }

    protected function getRow(int $id)
    {
        $queryBuilder = GeneralUtility::makeInstance(ConnectionPool::class)
            ->getQueryBuilderForTable('tx_news_domain_model_news');
        return $queryBuilder
            ->select('*')
            ->from('tx_news_domain_model_news')
            ->where(
                $queryBuilder->expr()->eq('uid', $queryBuilder->createNamedParameter($id, Connection::PARAM_INT))
            )
            ->setMaxResults(1)
            ->executeQuery()->fetchAssociative();
    }
}
