<?php

/**
 * The words Sharely's own admin screens show, translated on the server.
 *
 * @package KraftySprouts\Sharely
 * @since 1.3.0
 */

declare(strict_types=1);

namespace KraftySprouts\Sharely\Admin;

/**
 * The words Sharely's own admin screens show, translated on the server: a
 * screen's script has no way to translate its own.
 *
 * @since 1.3.0
 */
final class Words
{
    /**
     * The Buttons screen's words.
     *
     * @return array<string, string>
     *
     * @since 1.3.0
     */
    public static function buttons(): array
    {
        return [
            'title' => __('Buttons'),
            'about' => __('How your share buttons look and where they show.'),
            'parts' => __('What to change'),
            'lookPart' => __('Look'),
            'networksPart' => __('Networks'),
            'placePart' => __('Place'),
            'extrasPart' => __('Extras'),
            'look' => __('Look'),
            'show_as' => __('In articles, show'),
            'colors' => __('Colors'),
            'custom_color' => __('Your color'),
            'shape' => __('Shape'),
            'align' => __('Alignment'),
            'size' => __('Size'),
            'labels' => __('Labels'),
            'inline_position' => __('In articles'),
            'floating' => __('Floating bar'),
            'floatingHelp' => __('A side bar shows only on screens wide enough for it.'),
            'heading' => __('Heading'),
            'headingHelp' => __('A line above the buttons in articles. Leave empty for none.'),
            'computers' => __('On every screen'),
            'computersWithPhones' => __('On computers'),
            'phones' => __('On phones'),
            'chosen' => __(':count of :all networks'),
            'add' => __('Add a network'),
            'addOne' => __('Add :network'),
            'added' => __(':network added'),
            'remove' => __('Remove :network'),
            'removed' => __(':network removed'),
            'moveUp' => __('Move :network up'),
            'moveDown' => __('Move :network down'),
            'placed' => __(':network is now :place of :count'),
            'phone_set' => __('A different set on phones'),
            'more_after' => __('More button after'),
            'moreHelp' => __('Show this many buttons, then a More button that opens the rest. 0 shows them all.'),
            'show_counts' => __('Show counts to readers'),
            'showCountsHelp' => __('Shows how often an article was shared. The share report works either way.'),
            'counts_inline' => __('Counts in articles'),
            'counts_floating' => __('Counts on the floating bar'),
            'show_total' => __('A total beside counted buttons too'),
            'min_count' => __('Hide counts below'),
            'count_clicks' => __('Count share clicks'),
            'countClicksHelp' => __('Fills the report. No cookies, and nothing kept about the reader.'),
            'highlight' => __('Highlight to share'),
            'highlightHelp' => __('Selecting words in an article offers to share them.'),
            'quote_buttons' => __('Share buttons on quotes'),
            'quoteHelp' => __('Each quote in an article gets its own button.'),
            'pin_images' => __('Pin buttons on images'),
            'pinHelp' => __('A Pinterest button on the images in an article.'),
            'preview' => __('Preview'),
            'computer' => __('Computer'),
            'phone' => __('Phone'),
            'light' => __('Light'),
            'dark' => __('Dark'),
            'onArticle' => __('One of your own articles, with made-up counts.'),
            'onSample' => __('A sample page, with made-up counts. Publish an article to see it there.'),
            'previewFailed' => __('The preview couldn’t be drawn this time. Your choices still save.'),
            'unsaved' => __('Unsaved changes'),
            'discard' => __('Discard'),
            'save' => __('Save'),
            'saved' => __('Saved'),
            'saveFailed' => __('That couldn’t be saved. Try again.'),
            'importWaiting' => __('Your Novashare settings came with the import and are waiting.'),
            'importDone' => __('Your Novashare settings are here. Left to set by hand: :list'),
            'importApply' => __('Bring them over'),
            'importQueued' => __('Bringing your Novashare settings over. This takes a moment.'),
            'dismiss' => __('Dismiss'),
            'sampleTitle' => __('A sample article'),
            'sampleText' => __('This is where your article’s own words go. The buttons around it are the ones your readers will see.'),
        ];
    }

    /**
     * The report's words.
     *
     * @return array<string, string>
     *
     * @since 1.3.0
     */
    public static function report(): array
    {
        return [
            'title' => __('Report'),
            'about' => __('Which articles and networks are shared most.'),
            'period' => __('Period'),
            'recent' => __('Last 30 days'),
            'all' => __('All time'),
            'clicks' => __('Share clicks'),
            'up' => __('Up :percent% on the 30 days before'),
            'down' => __('Down :percent% on the 30 days before'),
            'same' => __('The same as the 30 days before'),
            'topNetwork' => __('Most used network'),
            'topArticle' => __('Most shared article'),
            'reported' => __('Shares the networks report'),
            'perDay' => __('Share clicks a day, last 30 days'),
            'dayClicks' => __(':day: :count share clicks'),
            'where' => __('Where people share'),
            'articles' => __('Most shared articles'),
            'article' => __('Article'),
            'networks' => __('Networks'),
            'find' => __('Find an article'),
            'noneFound' => __('No article matches.'),
            'meaning' => __('A share click means someone pressed a button. Networks don’t say whether the person then posted. One address counts once per article every ten minutes.'),
            'offTitle' => __('Share clicks aren’t being counted'),
            'offText' => __('Turn counting on to see which articles and networks your readers use. It keeps no cookies and nothing about the reader. Your buttons work the same either way.'),
            'offButton' => __('Turn on counting'),
            'onNow' => __('Counting is on'),
            'offNote' => __('Counting is off, so these numbers have stopped.'),
            'emptyTitle' => __('No share clicks yet'),
            'emptyText' => __('Counting is on. The first click on a share button shows here.'),
            'failed' => __('That couldn’t be done. Try again.'),
        ];
    }
}
