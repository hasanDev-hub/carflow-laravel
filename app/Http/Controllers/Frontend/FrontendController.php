<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\agent_contact;
use App\Models\Appointment;
use App\Models\Blog;
use App\Models\Blogcategory;
use App\Models\ContactUs;
use App\Models\Faq;
use App\Models\Listing;
use App\Models\Listing_element;
use App\Models\Package;
use App\Models\Schedule;
use App\Models\Subscribe;
use App\Models\User;
use Carbon\Carbon;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;


class FrontendController extends Controller
{
    // home page view
    public function homepage(){

        $page_data['recently_added_new_car'] = Listing::where('listings.condition', 'new')->where('listings.status', 1)->whereExists(function ($query) {
            $query->select('subscriptions.status')
                ->from('subscriptions')
                ->whereColumn('listings.user_id', 'subscriptions.user_id')
                ->where('subscriptions.status', 1);
        })->limit(4)->get();
        $page_data['recently_added_used_car'] = Listing::where('listings.condition', 'used')->where('listings.status', 1)->whereExists(function ($query) {
            $query->select('subscriptions.status')
                ->from('subscriptions')
                ->whereColumn('listings.user_id', 'subscriptions.user_id')
                ->where('subscriptions.status', 1);
        })->limit(4)->get();

        $page_data['packages'] = Package::where('status', 1)->get();
        $page_data['blogs'] = Blog::where('status', 1)->limit(3)->get();
        $page_data['faq'] = Faq::get();
        $page_data['brands'] = Listing_element::where('element_title', 'brand')->get();
        $page_data['models'] = Listing_element::where('element_title', 'model')->get();
        return view('index', $page_data);
    }

    // home page filter
    public function home_filter(Request $request){
        $query = Listing::query();
        if($request->condition != 'all'){
            $query = $query->where('condition', $request->condition);
            $page_data['condition'] = $request->condition;
        }
        if($request->brand != 'all'){
            $query = $query->where('brand', $request->brand);
        }
        if($request->model != 'all'){
            $query = $query->where('model', $request->model);
        }
        if($request->year != 'all'){
            $query = $query->where('year', $request->year);
        }
        $page_data['listings'] = $query->paginate(9);
        return view('fontend.grid_listings', $page_data);
    }


    //signin page
    public function contact(){
        return view('fontend.contact');
    }
    public function contact_massage(Request $request){
       $data['name'] = $request->name;
       $data['email'] = $request->email;
       $data['phone'] = $request->phone;
       $data['company'] = $request->company;
       $data['massage'] = $request->massage;
       $data['created_at'] = Carbon::now(get_settings('timezone'));
       $data['updated_at'] = Carbon::now(get_settings('timezone'));
       ContactUs::insert($data);
       Toastr::success(get_phrase('Massage Sent successfully'), get_phrase('Success'));
       return redirect()->back();
    }

    //blogs page
    public function blogs(){
        $page_data['blogs'] = Blog::where('status', 1)->paginate(6);
        $page_data['blog_category'] = Blogcategory::get();
        return view('fontend.blogs', $page_data);
    }
    public function blog_details($id){
        $page_data['blogs'] = Blog::where('status', 1)->paginate(6);
        $page_data['blog_category'] = Blogcategory::get();
        $page_data['blog'] = Blog::where('id', $id)->first();
        return view('fontend.blog-details', $page_data);
    }
    public function search_blog(Request $request){
        $page_data['blogs'] = Blog::where('title', 'like', '%' . $request->search . '%')->where('status', 1)->paginate(6);
        $page_data['blog_category'] = Blogcategory::get();
        return view('fontend.blogs', $page_data);
    }

    public function blog_category($id, $name){
        $page_data['blogs'] = Blog::where('blog_category_id', $id)->where('status', 1)->paginate(6);
        $page_data['blog_category'] = Blogcategory::get();
        return view('fontend.blogs', $page_data);
    }

    // pricing page
    public function pricing(){
        $page_data['packages'] = Package::where('status', 1)->get();
        $page_data['faq'] = Faq::get();
        return view('fontend.pricing', $page_data);
    }

    // listings views
    public function listings($view){
        
        $listings = Listing::where('listings.status', 1)
        ->whereExists(function ($query) {
            $query->select('subscriptions.status')
                ->from('subscriptions')
                ->whereColumn('listings.user_id', 'subscriptions.user_id')
                ->where('subscriptions.status', 1);
        })->paginate(9);
        $location_response = array();
        foreach($listings as $listing){

            $info = array(
                'name' => $listing->title,
                'lngLat' => [ $listing->longitude, $listing->latitude ]
            );
            array_push($location_response, $info);

        }
        $page_data['locations'] = json_encode($location_response);
       
        $page_data['listings'] = $listings;
        return view('fontend.'.$view.'_listings', $page_data);
    }

    // listing details
    public function listing_details($id){
        $page_data['listing'] = Listing::where('id', $id)->first();
        return view('fontend.listing_details', $page_data);
    }

    // listing filter 
    public function listing_filter(Request $request){

        if($request->search){
            $page_data['listings'] = Listing::where('listings.status', 1)
                    ->whereExists(function ($query) {
                        $query->select('subscriptions.status')
                            ->from('subscriptions')
                            ->whereColumn('listings.user_id', 'subscriptions.user_id')
                            ->where('subscriptions.status', 1);
                    })->paginate(9);
        }else{
            
            $page_data['condition'] = $request->condition;
       
            $listings = Listing::where('status', 1);
            if($request->location){
                $listings = $listings->where('area', 'LIKE', "%$request->location%");
            }
            if($request->condition){
                $listings = $listings->where('condition', $request->condition);
            }
            if($request->car_type){
                $listings = $listings->where('car_type', $request->car_type);
            }
            
            if($request->max_price || $request->min_price){
                $minPrice = $request->min_price;
                $maxPrice = $request->max_price;
                $listings = $listings->whereBetween('price', [$minPrice, $maxPrice]);
            }
            
            if ($request->max_mileage || $request->min_mileage) {
                $minMileage = (int)$request->min_mileage;
                $maxMileage = (int)$request->max_mileage;
                // Extract numeric part and cast to integer using regular expression
                $listings->whereRaw("CAST(SUBSTRING_INDEX(mileage, ' ', 1) AS UNSIGNED) BETWEEN $minMileage AND $maxMileage");
            }  
          
            $listings = $listings->whereExists(function ($query) {
                    $query->select('subscriptions.status')
                    ->from('subscriptions')
                    ->whereColumn('listings.user_id', 'subscriptions.user_id')
                    ->where('subscriptions.status', 1);
            });

            $page_data['listings'] = $listings->paginate(9);

            $page_data['car_type'] = $request->car_type;
            $page_data['condition'] = $request->condition;
            $page_data['location'] = $request->location;
            $page_data['max_price'] = $request->max_price;
            $page_data['min_price'] = $request->min_price;

            $page_data['max_mileage'] = $request->max_mileage;
            $page_data['min_mileage'] = $request->min_mileage;
        }
        return view('fontend.'.$request->view.'_listings', $page_data);
    }


    public function agent_details($id){
        $page_data['listings'] = Listing::where('listings.user_id', $id)
        ->whereExists(function ($query) {
            $query->select('subscriptions.status')
                ->from('subscriptions')
                ->whereColumn('listings.user_id', 'subscriptions.user_id')
                ->where('subscriptions.status', 1);
        })->limit(4)->get();
        $page_data['agent'] = User::where('id', $id)->first();
        return view('fontend.agent_details', $page_data);
    }

    // appointment filter day to time
    public function appointment_day_time(Request $request){
        $day = json_encode($request->day);
        $schedules = Schedule::where('user_id', $request->agent_id)->where('weekly_schedule', 'LIKE', "%$day%")->get();
        $timeSlots = array();
        foreach($schedules as $schedule){
            $appointment = Appointment::where('day', $request->day)->where('agent_id', $request->agent_id)->where('schedule_id', $schedule->id)->first();
            if(!$appointment){
                array_push($timeSlots, $schedule->start_time);
            }
        }
        return Response::json($timeSlots);
    }

    // booking appointment
    public function booking_appointment(Request $request){
        $day = json_encode($request->appointment_day);
        $schedules = Schedule::where('user_id', $request->agent_id)->where('start_time', $request->appointment_time)->where('weekly_schedule', 'LIKE', "%$day%")->first();
      
        if(!user('id')){
            Toastr::error(get_phrase('Need to Login'), get_phrase('Alert'));
            return redirect()->back();
        }
        if($request->agent_id == user('id')){
            Toastr::error(get_phrase("You can't book your own Listing"), get_phrase('Alert'));
            return redirect()->back();
        }
        if(!$schedules->id){
            Toastr::error(get_phrase('Schedule not available'), get_phrase('Alert'));
            return redirect()->back();
        }
        $data = array(
            'day' => $request->appointment_day,
            'date' => $request->appointment_time,
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'message' => $request->message,
            'listing_id' => $request->listing_id,
            'schedule_id' => $schedules->id,
            'type' => $request->type,
            'customer_id' => user('id'),
            'agent_id' => $request->agent_id,
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone')),
        );
        $exist = Appointment::where('date', $request->appointment_time)->where('day', $request->appointment_day);
        if($exist->first()){
            Toastr::error(get_phrase('Already booked'), get_phrase('Alert'));
            return redirect()->back();
        }else{
            $exist_person = $exist->where('listing_id', $request->listing_id)->where('customer_id', user('id'))->first();
            if($exist_person){
                Toastr::error(get_phrase('You already booked'), get_phrase('Alert'));
                return redirect()->back();
            }else{
                Appointment::insert($data);
                Toastr::success(get_phrase('Booking Successfully'), get_phrase('Success'));
                return redirect()->back();
            }
        }

    }

    // map view
    public function map_view(){
        $listings = Listing::where('status', 1)->paginate(9);
        $location_response = array();
        foreach($listings as $listing){

            $info = array(
                'name' => $listing->title,
                'lngLat' => [ $listing->longitude, $listing->latitude ]
            );
            array_push($location_response, $info);

        }
        $page_data['locations'] = json_encode($location_response);
        return view('fontend.map', $page_data);
    }

    // subscribe to this application
    public function subscribe(Request $request){
        $validated = $request->validate([
            'email' => 'required'
        ]);
        $data['email'] = $request->email;
        $data['created_at'] = Carbon::now(get_settings('timezone'));
        $data['updated_at'] = Carbon::now(get_settings('timezone'));
        if(isset(Subscribe::where('email', $request->email)->first()->email)){
            Toastr::error(get_phrase('Already Subscribe'), get_phrase('Alert'));
            return redirect()->back();
        }else{
            Subscribe::insert($data);
            Toastr::success(get_phrase('Successfully Subscribe'), get_phrase('Success'));
            return redirect()->back();
        }
    }

    // insert zoom link
    public function zoom_link($id, $page){
        $page_data['page'] = $page;
        $page_data['id'] = $id;
        $page_data['appointment'] = Appointment::where('id', $id)->first();
        return view('user.zoom_link', $page_data);
    }

    // post zoom link
    public function zoom_link_post(Request $request, $id){
        $data['zoom_meeting_link'] = $request->link;
        Appointment::where('id', $id)->update($data);
        Toastr::success(get_phrase('Save Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // contact agent 
    public function contact_agent(Request $request){
        $user = User::where('id', $request->agent_id)->first();
        $data = array(
            'agent_id' => $request->agent_id,
            'user_id' => user('id'),
            'name' => $request->name,
            'email' => $user->email,
            'subject' => $request->subject,
            'phone' => $request->phone,
            'message' => $request->message,
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone')),
        );

        Config(['mail.mailers.smtp.transport' => get_settings('smtp_protocol')]);
        Config(['mail.mailers.smtp.host' => get_settings('smtp_host')]);
        Config(['mail.mailers.smtp.port' => (int)get_settings('smtp_port')]);
        Config(['mail.mailers.smtp.encryption' => get_settings('smtp_crypto')]);
        Config(['mail.mailers.smtp.username' => get_settings('smtp_user')]);
        Config(['mail.mailers.smtp.password' => get_settings('smtp_pass')]);
        Config(['mail.from.address' =>get_settings('smtp_from_email')]);
        Config(['mail.from.name' => get_settings('system_title')]);

        $data1['to'] = $user->email;
        $data1['subject'] = $request->subject;
        $page_data['body'] = $request->message;
        try {
            Mail::send('email_template', $page_data, function($message) use ($data1){
                $message->to($data1['to']);
                $message->subject($data1['subject']);
            });
        } catch (\Exception $e) {}

        agent_contact::insert($data);
        Toastr::success(get_phrase('Email Send Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

 
}
