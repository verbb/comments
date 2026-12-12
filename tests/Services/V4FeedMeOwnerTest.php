<?php
use craft\db\Table;
use Tests\Support\Fixtures\MultiSiteFixtureFactory;
use verbb\comments\integrations\CommentFeedMeElement;

/**
 * Feed Me isn't installed in the test app, so these stand in for the two pieces of it the owner lookup uses.
 */
if (!class_exists(\craft\feedme\base\Element::class)) {
    eval('namespace craft\feedme\base; abstract class Element extends \yii\base\Component { public function fetchSimpleValue($feedData, $fieldInfo) { return $feedData["value"] ?? null; } }');
}

if (!class_exists(\Cake\Utility\Hash::class)) {
    eval('namespace Cake\Utility; class Hash { public static function get($data, $path, $default = null) { return \craft\helpers\ArrayHelper::getValue($data, $path, $default); } }');
}

function feedMeOwner(int $siteId, string $match, string $value): ?int
{
    // Its constructor listens for Feed Me's own events.
    $adapter = (new ReflectionClass(CommentFeedMeElement::class))->newInstanceWithoutConstructor();
    $adapter->setModel(['siteId' => $siteId]);

    return (fn(): ?int => $this->parseOwnerId(['value' => $value], ['options' => ['match' => $match]]))->call($adapter);
}

it('matches an owner on the feed’s site when another site has an element with the same slug', function(string $match) {
    ['primary' => $first, 'secondary' => $secondary] = MultiSiteFixtureFactory::sameOwnerDifferentSites('Feed owner one');
    ['primary' => $second] = MultiSiteFixtureFactory::sameOwnerDifferentSites('Feed owner two');
    $value = 'shared-' . uniqid();
    $set = static function(int $elementId, int $siteId, string $value) use ($match): void {
        Craft::$app->getDb()->createCommand()->update(Table::ELEMENTS_SITES, [$match => $value], ['elementId' => $elementId, 'siteId' => $siteId])->execute();
    };

    // The same value belongs to a different element on each site.
    $set((int)$first->id, (int)$first->siteId, $value);
    $set((int)$second->id, (int)$secondary->siteId, $value);

    expect(feedMeOwner((int)$first->siteId, $match, $value))->toBe((int)$first->id)
        ->and(feedMeOwner((int)$secondary->siteId, $match, $value))->toBe((int)$second->id);

    // An element that only matches on another site is still found, as before.
    $set((int)$second->id, (int)$secondary->siteId, $value . '-other');

    expect(feedMeOwner((int)$secondary->siteId, $match, $value))->toBe((int)$first->id)
        ->and(feedMeOwner((int)$secondary->siteId, $match, 'missing-' . uniqid()))->toBeNull();
})->with(['slug', 'title', 'uri']);
