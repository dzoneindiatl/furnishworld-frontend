<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class GuestReviewRouteTest extends TestCase
{
    public function test_add_review_route_is_available_to_guest_users(): void
    {
        $route = Route::getRoutes()->getByName('front-user.addReview');

        $this->assertNotNull($route);
        $this->assertContains('POST', $route->methods());
        $this->assertNotContains('AuthCustomer', $route->middleware());
    }
}
