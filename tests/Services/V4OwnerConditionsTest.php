<?php
use craft\elements\Asset;
use craft\models\EntryType;
use craft\models\Section;
use craft\models\Section_SiteSettings;
use craft\models\Volume;
use Tests\Support\Fixtures\CommentsFixtureFactory;
use verbb\comments\Comments;
use verbb\comments\elements\Comment;
use verbb\comments\elements\conditions\EntrySectionConditionRule;
use verbb\comments\elements\conditions\EntryTypeConditionRule;
use verbb\comments\elements\conditions\OwnerTypeConditionRule;
use craft\elements\Entry;

it('can filter by owner type, section and entry type together', function() {
    $entry = CommentsFixtureFactory::entry('Filtered owner');
    $comment = CommentsFixtureFactory::comment($entry, 'Filtered comment');

    $found = Comment::find()
        ->status(null)
        ->ownerType(Entry::class)
        ->ownerSectionId($entry->sectionId)
        ->ownerEntryTypeId($entry->typeId)
        ->ids();

    expect($found)->toContain($comment->id);
});

it('can filter by owner section and entry type handles', function() {
    $entry = CommentsFixtureFactory::entry('Filtered by handle');
    $comment = CommentsFixtureFactory::comment($entry, 'Handle-filtered comment');

    $byHandles = Comment::find()
        ->status(null)
        ->ownerSection($entry->getSection()->handle)
        ->ownerEntryType($entry->getType()->handle)
        ->ids();

    expect($byHandles)->toContain($comment->id);
});

it('matches owner condition rules against the owner rather than the comment', function() {
    $entry = CommentsFixtureFactory::entry('Rule owner');
    $comment = CommentsFixtureFactory::comment($entry, 'Rule comment');

    $section = new EntrySectionConditionRule(['values' => [$entry->getSection()->uid]]);
    $type = new EntryTypeConditionRule(['values' => [$entry->getType()->uid]]);
    $ownerType = new OwnerTypeConditionRule(['values' => [Entry::class]]);

    expect($section->matchElement($comment))->toBeTrue()
        ->and($type->matchElement($comment))->toBeTrue()
        ->and($ownerType->matchElement($comment))->toBeTrue();
});

/**
 * An entry in a second section with its own entry type, so a section or entry type filter has
 * something to leave out.
 */
function ownerCriteriaOtherEntry(): Entry
{
    $entries = Craft::$app->getEntries();
    $section = $entries->getSectionByHandle('commentsOtherSection');

    if (!$section) {
        $type = $entries->getEntryTypeByHandle('commentsOther') ?? new EntryType(['name' => 'Comments Other', 'handle' => 'commentsOther']);

        if (!$type->id && !$entries->saveEntryType($type)) {
            throw new RuntimeException('Failed creating the second entry type: ' . json_encode($type->getErrors()));
        }

        $section = new Section([
            'name' => 'Comments Other',
            'handle' => 'commentsOtherSection',
            'type' => Section::TYPE_CHANNEL,
            'enableVersioning' => false,
            'siteSettings' => [
                new Section_SiteSettings([
                    'siteId' => Craft::$app->getSites()->getPrimarySite()->id,
                    'enabledByDefault' => true,
                    'hasUrls' => false,
                ]),
            ],
        ]);
        $section->setEntryTypes([$type]);

        if (!$entries->saveSection($section)) {
            throw new RuntimeException('Failed creating the second section: ' . json_encode($section->getErrors()));
        }

        $section = $entries->getSectionByHandle('commentsOtherSection');
    }

    $entry = new Entry([
        'sectionId' => $section->id,
        'typeId' => $section->getEntryTypes()[0]->id,
        'siteId' => Craft::$app->getSites()->getPrimarySite()->id,
        'title' => 'Other section owner',
        'enabled' => true,
    ]);

    if (!Craft::$app->getElements()->saveElement($entry)) {
        throw new RuntimeException('Failed creating the second section entry: ' . json_encode($entry->getErrors()));
    }

    return $entry;
}

it('filters by owner section and entry type passed in a criteria array', function() {
    $entry = CommentsFixtureFactory::entry('Criteria owner');
    $comment = CommentsFixtureFactory::comment($entry, 'Criteria comment');
    $other = CommentsFixtureFactory::comment(ownerCriteriaOtherEntry(), 'Other section comment');

    // `craft.comments.fetch({ ... })` sets these as properties rather than calling their methods.
    $bySection = Comments::$plugin->getComments()->fetch(['status' => null, 'ownerSection' => $entry->getSection()->handle])->ids();
    $byType = Comments::$plugin->getComments()->fetch(['status' => null, 'ownerEntryType' => $entry->getType()])->ids();
    $byMethod = Comment::find()->status(null)->ownerSection($entry->getSection()->handle)->ids();

    expect($bySection)->toContain($comment->id)
        ->not->toContain($other->id)
        ->and($byType)->toContain($comment->id)
        ->not->toContain($other->id)
        ->and($bySection)->toBe($byMethod);
});

it('lets a chained owner section or entry type call replace one from a criteria array', function() {
    $entry = CommentsFixtureFactory::entry('Chained owner');
    $comment = CommentsFixtureFactory::comment($entry, 'Chained comment');
    $otherEntry = ownerCriteriaOtherEntry();
    $other = CommentsFixtureFactory::comment($otherEntry, 'Other chained comment');
    $comments = Comments::$plugin->getComments();

    // As with Craft's entry queries, the last call wins over the criteria array.
    $bySection = $comments->fetch(['status' => null, 'ownerSection' => $otherEntry->getSection()->handle])->ownerSection($entry->getSection()->handle)->ids();
    $bySectionId = $comments->fetch(['status' => null, 'ownerSection' => $otherEntry->getSection()->handle])->ownerSectionId($entry->sectionId)->ids();
    $byType = $comments->fetch(['status' => null, 'ownerEntryType' => $otherEntry->getType()])->ownerEntryType($entry->getType())->ids();
    $byTypeId = $comments->fetch(['status' => null, 'ownerEntryType' => $otherEntry->getType()])->ownerEntryTypeId($entry->typeId)->ids();
    $cleared = $comments->fetch(['status' => null, 'ownerSection' => $otherEntry->getSection()->handle])->ownerSection(null)->ids();

    foreach ([$bySection, $bySectionId, $byType, $byTypeId] as $ids) {
        expect($ids)->toContain($comment->id)
            ->not->toContain($other->id);
    }

    expect($cleared)->toContain($comment->id)
        ->toContain($other->id);
});

it('does not expire elements that have no post date', function() {
    $settings = Comments::$plugin->getSettings();
    $settings->autoCloseDays = 1;

    expect(Comments::$plugin->getComments()->checkExpired(CommentsFixtureFactory::user('noPostDate')))->toBeFalse();
});

it('checks asset owners against their volume in the permission settings', function() {
    $asset = new class () extends Asset {
        public function getVolume(): Volume
        {
            return new Volume(['uid' => 'allowed-volume']);
        }
    };

    $settings = Comments::$plugin->getSettings();
    $settings->permissions = [get_class($asset) => ['allowed-volume']];
    expect(Comments::$plugin->getComments()->checkPermissions($asset))->toBeTrue();

    $settings->permissions = [get_class($asset) => ['other-volume']];
    expect(Comments::$plugin->getComments()->checkPermissions($asset))->toBeFalse();
});

it('finds no comments for an owner section handle that does not exist', function() {
    $entry = CommentsFixtureFactory::entry('Unknown section owner');
    CommentsFixtureFactory::comment($entry, 'Comment that should not match');

    expect(Comment::find()->status(null)->ownerSection('noSuchSection')->ids())->toBe([])
        ->and(Comment::find()->status(null)->ownerSection('noSuchSection')->count())->toBe(0)
        ->and(Comment::find()->status(null)->ownerSectionId([])->ids())->toBe([]);
});
