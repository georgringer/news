<?php

declare(strict_types=1);

/*
 * This file is part of the "news" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 */

namespace GeorgRinger\News\ViewHelpers\Format;

use TYPO3Fluid\Fluid\Core\ViewHelper\AbstractViewHelper;

/**
 * ViewHelper to render a date as iCalendar DATE-TIME value in UTC
 *
 * # Example: Basic example
 * <code>
 * DTSTART:<n:format.iCalendarDate>{newsItem.datetime}</n:format.iCalendarDate>
 * </code>
 * <output>
 * DTSTART:20261027T130000Z
 * </output>
 */
class ICalendarDateViewHelper extends AbstractViewHelper
{
    public function initializeArguments(): void
    {
        $this->registerArgument('date', \DateTimeInterface::class, 'Date to render');
    }

    public function render(): string
    {
        $date = $this->renderChildren();
        return $date instanceof \DateTimeInterface ? gmdate('Ymd\THis\Z', $date->getTimestamp()) : '';
    }

    public function getContentArgumentName(): string
    {
        return 'date';
    }
}
