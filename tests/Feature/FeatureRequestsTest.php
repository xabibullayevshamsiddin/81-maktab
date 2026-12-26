<?php

namespace Tests\Feature;

use App\Models\FeatureRequest;
use App\Models\FeatureRequestReply;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class FeatureRequestsTest extends TestCase
{
    use MakesUsers;
    use RefreshDatabase;

    public function test_user_suggests_once_and_others_vote(): void
    {
        $author = $this->userAs(User::ROLE_USER);
        $this->actingAs($author)->post(route('feature-requests.store'), ['title' => 'Tungi rejim'])->assertSessionHas('success');
        $this->post(route('feature-requests.store'), ['title' => 'Ikkinchi'])->assertSessionHas('error');
        $request = FeatureRequest::query()->sole();
        $this->get(route('feature-requests.index'))->assertOk()->assertSee('Tungi rejim');

        $this->actingAs($this->userAs(User::ROLE_USER));
        $this->post(route('feature-requests.vote', $request))->assertSessionHas('success');
        $this->assertSame(1, $request->votes()->count());
        $this->post(route('feature-requests.vote', $request))->assertSessionHas('success');
        $this->assertSame(0, $request->votes()->count());

        $request->update(['status' => FeatureRequest::STATUS_DONE]);
        $this->post(route('feature-requests.vote', $request))->assertSessionHas('error');
        $this->assertSame(0, $request->votes()->count());
    }

    public function test_only_staff_reply_and_only_owner_or_admin_delete(): void
    {
        $author = $this->userAs(User::ROLE_USER);
        $request = FeatureRequest::query()->create(['user_id' => $author->id, 'title' => 'Taklif', 'is_active' => true, 'status' => 'pending']);

        $this->actingAs($author)->post(route('feature-requests.replies.store', $request), ['message' => 'Men'])->assertForbidden();
        $this->actingAs($this->userAs(User::ROLE_MODERATOR))->post(route('feature-requests.replies.store', $request), ['message' => 'Ko‘ramiz'])->assertSessionHas('success');
        $reply = FeatureRequestReply::query()->sole();

        $this->actingAs($this->userAs(User::ROLE_USER));
        $this->delete(route('feature-requests.replies.destroy', $reply))->assertForbidden();
        $this->delete(route('feature-requests.destroy', $request))->assertForbidden();
        $this->actingAs($author)->delete(route('feature-requests.destroy', $request))->assertSessionHas('success');
        $this->assertModelMissing($request);
    }
}
