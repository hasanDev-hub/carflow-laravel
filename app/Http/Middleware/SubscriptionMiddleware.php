<?php

namespace App\Http\Middleware;

use App\Models\Subscription;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubscriptionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user_id = user('id');
        $has_subscription = Subscription::where('user_id', $user_id)->get()->count();
        $current_subscription = Subscription::where('user_id', $user_id)->orderBy('id', 'DESC')->first();

        $today = date("Y-m-d");
        $today_time = strtotime($today);
        if(isset($current_subscription->expire_date) && $has_subscription > 0){
            if(strtotime($current_subscription->expire_date) > $today_time){
                if($current_subscription->status == 1){
                    return $next($request);
                }else{
                    return redirect('customer/become-an-agent');
                }
            }else{
                return redirect('customer/become-an-agent');
            }
        }else{
            return redirect('customer/become-an-agent');
        }
    }
}
