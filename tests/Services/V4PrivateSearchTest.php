<?php

use craft\elements\User;
use Tests\Support\Fixtures\CommentsFixtureFactory;
use verbb\comments\elements\Comment;

/**
 * The search index holds each guest's address, so what someone searches for mustn't say whose it is.
 */
function privateSearchIds(int $entryId, string $search, ?User $user = null, bool $textAndNameOnly = false): array
{
    Craft::$app->getUser()->setIdentity($user);

    return Comment::find()->ownerId($entryId)->status(null)->searchTextAndNameOnly($textAndNameOnly)->search($search)->ids();
}

beforeEach(function(): void {
    $this->entry = CommentsFixtureFactory::entry('Private search');
    $this->comment = CommentsFixtureFactory::guestComment($this->entry, 'Marmalade recipe', 'Paddington', 'hidden.person@private.test');
});

it('doesn’t match a term that names the address for someone who can’t see it', function(string $search): void {
    expect(privateSearchIds($this->entry->id, $search))->toBe([]);
})->with([
    'authorEmail:*hidden*',
    'authorEmail::hidden.person@private.test',
    'AUTHOREMAIL:hidden*',
    'authorEmail:*',
    'nothing OR authorEmail:*hidden*',
    'marmalade authorEmail:*hidden*',
    // Finding everything else would say the same thing
    'marmalade -authorEmail:*someoneelse*',
]);

it('still finds comments by their text and author', function(string $search): void {
    expect(privateSearchIds($this->entry->id, $search))->toBe([$this->comment->id]);
})->with(['marmalade', 'paddington', 'authorName:paddington', 'nothing OR marmalade', 'marmalade -sardines']);

it('lets an admin search by address, unless it’s kept to text and names', function(): void {
    $admin = User::find()->admin()->status(null)->one();

    expect(privateSearchIds($this->entry->id, 'authorEmail:*hidden*', $admin))->toBe([$this->comment->id])
        ->and(privateSearchIds($this->entry->id, 'authorEmail:*hidden*', $admin, true))->toBe([]);
});
