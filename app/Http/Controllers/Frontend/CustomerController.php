<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\agent_contact;
use App\Models\Appointment;
use App\Models\City;
use App\Models\Country;
use App\Models\Follow_agent;
use App\Models\Listing;
use App\Models\Listing_feature;
use App\Models\Listing_specification;
use App\Models\Message;
use App\Models\Message_head;
use App\Models\Package;
use App\Models\Review;
use App\Models\Schedule;
use App\Models\State;
use App\Models\Subscription;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CustomerController extends Controller
{
    // account information
    public function profile_update(Request $request, $param1){
        if($param1 == 'information'){
            $validated = $request->validate([
                'name' => 'required','email' => 'required','phone' => 'required','facebook' => 'required','twitter' => 'required','linkedin' => 'required','gender' => 'required','bio' => 'required',
            ]);
            if($request->image){
                $image_name = rand().'.'.$request->image->extension();
            }else{
                $image_name = user('image');
            }
            $data = array (
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'facebook' => $request->facebook,
                'twitter' => $request->twitter,
                'Linkedin' => $request->linkedin,
                'gender' => $request->gender,
                'bio' => $request->bio,
                'image' => $image_name,
            );
            if($request->image){
                if(file_exists('storage/user/'.user('image'))){
                    unlink('storage/user/'.user('image'));
                }
                $request->image->storeAs('public/user/',$image_name);
            }
            $update = User::where('id', user('id'))->update($data);
            if($update){
                Toastr::success(get_phrase('Update successfully'), get_phrase('Success'));
                return redirect()->back();
            }
        }elseif($param1 == 'address'){
            $validated = $request->validate([
                'country' => 'required','state' => 'required','address_line' => 'required','zip_code' => 'required'
            ]);
            $data = array (
                'country' => $request->country,
                'state' => $request->state,
                'address_line' => $request->address_line,
                'zip_code' => $request->zip_code,
            );
            User::where('id', user('id'))->update(['address'=>json_encode($data)]);
            Toastr::success(get_phrase('Update successfully'), get_phrase('Success'));
            return redirect()->back();
        }elseif($param1 == 'password'){
            $validated = $request->validate([
                'old_password' => 'required',
                'new_password' => 'required'
            ]);
            if (Hash::check($request->old_password, user('password'))) {
                $password = Hash::make($request->new_password);
                User::where('id', user('id'))->update(['password'=>$password]);
                Toastr::success(get_phrase('Password Update Successfully'), get_phrase('Success'));
                return redirect()->back();
            }else{
                Toastr::error(get_phrase('Password Not match'), get_phrase('Retry'));
                return redirect()->back();
            }
        }
        
    }

    // wishlist list view
    public function wishlist_list(){
        $page_data['wishlists'] = Wishlist::where('user_id', user('id'))->paginate(5);
        return view('user.wishlist', $page_data);
    }

    // appointment list view
    public function appointment_list($user){
        $page_data['appointments'] = Appointment::where($user.'_id', user('id'))->paginate(10);
        return view('user.'.$user.'_appointment', $page_data);
    }

    // delete appointment 
    public function delete_appointment($id){
        Appointment::where('id', $id)->delete();
        Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // contact list view
    public function customer_contact_list(){
        $page_data['contact_lists'] = agent_contact::where('user_id', user('id'))->paginate(10);
        return view('user.customer_contact_list', $page_data);
    }
    // contact list view
    public function agent_contact_list(){
        $page_data['contact_lists'] = agent_contact::where('agent_id', user('id'))->paginate(10);
        return view('user.agent_contact_list', $page_data);
    }

    // message modal view
    public function contact_agent_modal($client_id, $agent_id){
        $page_data['client_id'] = $client_id;
        $page_data['agent_id'] = $agent_id;

        return view('user.contact_model', $page_data);
    }

    // reply contact 
    public function contact_reply($client_id){
        $page_data['client_id'] = $client_id;
        return view('user.reply_box', $page_data);
    }

    // remove contact 
    public function remove_contact($id){
        agent_contact::where('id', $id)->delete();
        Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // email reply
    public function email_reply(Request $request, $id){
        Config(['mail.mailers.smtp.transport' => get_settings('smtp_protocol')]);
        Config(['mail.mailers.smtp.host' => get_settings('smtp_host')]);
        Config(['mail.mailers.smtp.port' => get_settings('smtp_port')]);
        Config(['mail.mailers.smtp.encryption' => get_settings('smtp_crypto')]);
        Config(['mail.mailers.smtp.username' => get_settings('smtp_user')]);
        Config(['mail.mailers.smtp.password' => get_settings('smtp_pass')]);
        Config(['mail.from.address' =>get_settings('smtp_from_email')]);
        Config(['mail.from.name' => get_settings('system_title')]);

        $user = User::where('id', $id)->first();
        $data['to'] = $user->email;
        $data['subject'] = $request->subject;
        $page_data['body'] = $request->message;
        Mail::send('email_template', $page_data, function($message) use ($data){
            $message->to($data['to']);
            $message->subject($data['subject']);
        });
        Toastr::success(get_phrase('Email sent Successfully'), get_phrase('Success'));
        return redirect()->back();

    }
    

    // following agent list
    public function following_agent_list(){
        $page_data['agents'] = Follow_agent::where('user_id', user('id'))->paginate(10);
        return view('user.following_agent', $page_data);
    }

    public function follow_agent($id){
        $data['user_id'] = user('id');
        $data['agent_id'] = $id;
        $data['created_at'] = Carbon::now(get_settings('timezone'));
        $data['updated_at'] = Carbon::now(get_settings('timezone'));
        $agent = Follow_agent::where('user_id', user('id'))->where('agent_id', $id)->first();
        if($agent){
            Follow_agent::where('user_id', user('id'))->where('agent_id', $id)->delete();
            Toastr::success(get_phrase('Unfollow Successfully'), get_phrase('Success'));
        }else{
            Follow_agent::insert($data);
            Toastr::success(get_phrase('Follow Successfully'), get_phrase('Success'));
        }
        return redirect()->back();
    }

    // customer my listing view
    public function my_listings(){
        $page_data['listings'] = Listing::where('user_id', user('id'))->paginate(5);
        return view('user.my_listings', $page_data);
    }

    // edit listing view
    public function edit_listing($id){
        $page_data['listing'] = Listing::where('id', $id)->first();
        $page_data['features'] = Listing_feature::where('feature_id', 0)->where('listing_id', $id)->get();
        $page_data['specifications'] = Listing_specification::where('specification_id', 0)->where('listing_id', $id)->get();
        return view('user.edit_listing', $page_data);
    }

    // add feature
    public function add_feature($id = ''){
        $page_data['page'] = 'add';
        $page_data['id'] = $id;
        return view('user.listing_feature', $page_data);
    }
    
    // create feature
    public function create_feature(Request $request){
        $validated = $request->validate([
            'id' => 'required',
            'feature' => 'required'
        ]);
        $data = array(
            'listing_id' => $request->id,
            'feature_id' => 0,
            'feature' => $request->feature,
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone')),
        );
        Listing_feature::insert($data);
        Toastr::success(get_phrase('Create Successfully'), get_phrase('Success'));
        return redirect()->back()->with(['param'=>'feature']);
    }

    // edit feature
    public function edit_feature($id){
        $page_data['page'] = 'update';
        $page_data['feature_id'] = $id;
        $page_data['feature'] = Listing_feature::where('id', $id)->first();
        return view('user.listing_feature', $page_data);
    }

    // update feature
    public function update_feature(Request $request, $id){
        $validated = $request->validate([
            'feature' => 'required'
        ]);
        Listing_feature::where('id', $id)->update(['feature'=>$request->feature]);
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect()->back()->with(['param'=>'feature']);
    }

    // delete Feature 
    public function delete_feature($id, $param1 = ''){
        if($param1 == 'delete'){
            $feature = Listing_feature::where('id', $id);
            $feature_id = $feature->first()->feature_id;
            $feature->delete();
            Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
            return redirect()->back()->with(['param'=>'feature','param2'=>'collapse'.$feature_id]);
        }elseif($param1 == 'view'){
            $page_data['page'] = 'delete';
            $page_data['delete_id'] = $id;
            return view('user.listing_feature', $page_data);
        }
    }

    // add sub feature
    public function sub_feature($feature_id, $listing_id){
        $page_data['page'] = 'add';
        $page_data['id'] = $feature_id;
        $page_data['listing_id'] = $listing_id;
        return view('user.listing_feature', $page_data);
    }

    // create sub feature
    public function create_sub_feature(Request $request, $id){
        $validated = $request->validate([
            'id' => 'required',
            'feature' => 'required'
        ]);
        $data = array(
            'listing_id' => $request->listing_id,
            'feature_id' => $request->id,
            'feature' => $request->feature,
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone')),
        );
        Listing_feature::insert($data);
        Toastr::success(get_phrase('Create Successfully'), get_phrase('Success'));
        return redirect()->back()->with(['param'=>'feature','param2'=>'collapse'.$request->id]);
    }

    // add specification
    public function add_specification($id = ''){
        $page_data['page'] = 'add';
        $page_data['id'] = $id;
        return view('user.listing_specification', $page_data);
    }

    // edit specification
    public function edit_specification($id){
        $page_data['page'] = 'update';
        $page_data['specification_id'] = $id;
        $page_data['specification'] = Listing_specification::where('id', $id)->first();
        return view('user.listing_specification', $page_data);
    }

    // create specification
    public function create_specification(Request $request){
        $validated = $request->validate([
            'id' => 'required',
            'specification' => 'required'
        ]);
        $data = array(
            'listing_id' => $request->id,
            'specification_id' => 0,
            'specification' => $request->specification,
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone')),
        );
        Listing_specification::insert($data);
        Toastr::success(get_phrase('Create Successfully'), get_phrase('Success'));
        return redirect()->back()->with(['param'=>'specification']);
    }

    // update specification 
    public function update_specification(Request $request, $id){
        $validated = $request->validate([
            'specification' => 'required'
        ]);
        Listing_specification::where('id', $id)->update(['specification'=>$request->specification]);
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect()->back()->with(['param'=>'specification']);
    }

    // delete Specification 
    public function delete_specification($id, $param1 = ''){
        if($param1 == 'delete'){
            $specification = Listing_specification::where('id', $id);
            $specification_id = $specification->first()->specification_id;
            $specification->delete();
            Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
            return redirect()->back()->with(['param'=>'specification','param3'=>'scollapse'.$specification_id]);
        }elseif($param1 == 'view'){
            $page_data['page'] = 'delete';
            $page_data['delete_id'] = $id;
            return view('user.listing_specification', $page_data);
        }
    }

    // sub sub_specification
    public function sub_specification($specification_id, $listing_id){
        $page_data['page'] = 'sub_specification';
        $page_data['specification_id'] = $specification_id;
        $page_data['listing_id'] = $listing_id;
        return view('user.listing_specification', $page_data);
    }

    // create sub specification
    public function create_sub_specification(Request $request, $id){
        $validated = $request->validate([
            'title' => 'required',
            'value' => 'required',
            'listing_id' => 'required'
        ]);
        $data = array(
            'listing_id' => $request->listing_id,
            'specification_id' => $id,
            'specification' => json_encode([$request->title, $request->value]),
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone')),
        );
        Listing_specification::insert($data);
        Toastr::success(get_phrase('Create Successfully'), get_phrase('Success'));
        return redirect()->back()->with(['param'=>'specification','param3'=>'scollapse'.$request->id]);
    }
    
    // become an agent
    public function become_an_agent(){
        return view('user.become_an_agent');
    }
    
    // get state 
    public function get_state($id){
        
        $states = State::where('country_id', $id)->get();
        $counter= State::where('country_id', $id)->get()->count();
        $options="";
        
        if($counter==0)
        {
            $options='<option value=""> No state found </option>';
            
        }
        else
        {
            foreach ($states as $state) :
                $options .= '<option value="' . $state->id . '">' . $state->title . '</option>';
            endforeach;
            
        }
        
        echo $options;
    }
    
    public function stateWiseCity($id)
    {
        $cities = City::where('country_id', $id)->get();
        $counter = City::where('country_id', $id)->get()->count();
        $options="";
        
        if($counter==0)
        {
            $options='<option value=""> No city found </option>';
        }
        else
        {
            foreach ($cities as $city) :
                $options .= '<option value="' . $city->id . '">' . $city->title . '</option>';
            endforeach;
            
        }
        echo $options;
        
    }
    
    // create listings
    public function create_listing(){
        return view('user.create_listing');
    }

    // create listing
    public function post_listing(Request $request){
        $validated = $request->validate([
            'listing_title' => 'required',
            'sub_title' => 'required',
            'description' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'year' => 'required',
            'car_type' => 'required',
            'transmission' => 'required',
            'fuel_type' => 'required',
            'engine_size' => 'required',
            'cylinder' => 'required',
            'interior_color' => 'required',
            'exterior_color' => 'required',
            'drive_train' => 'required',
            'trim' => 'required',
            'mileage' => 'required',
            'vin' => 'required',
            'price' => 'required',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'area' => 'required',
            'address' => 'required',
            'postal_code' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'condition' => 'required',
        ]);
        $data = array (
            'user_id' => user('id'),
            'title' => $request->listing_title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'brand' => $request->brand,
            'model' => $request->model,
            'year' => $request->year,
            'car_type' => $request->car_type,
            'transmission' => $request->transmission,
            'fuel_type' => $request->fuel_type,
            'engine_size' => $request->engine_size,
            'cylinder' => $request->cylinder,
            'exterior_color' => $request->exterior_color,
            'interior_color' => $request->interior_color,
            'drive_train' => $request->drive_train,
            'mileage' => $request->mileage,
            'trim' => $request->trim,
            'vin' => $request->vin,
            'status' => $request->status,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'area' => $request->area,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'condition' => $request->condition,

        );
        Listing::insert($data);
        Toastr::success(get_phrase('Listing Create Successfully'), get_phrase('Success'));
        return redirect('customer/my-listings');
    }

    // update listing  
    public function update_listing(Request $request, $id){
        $validated = $request->validate([
            'listing_title' => 'required',
            'sub_title' => 'required',
            'description' => 'required',
            'brand' => 'required',
            'model' => 'required',
            'year' => 'required',
            'car_type' => 'required',
            'transmission' => 'required',
            'fuel_type' => 'required',
            'engine_size' => 'required',
            'cylinder' => 'required',
            'interior_color' => 'required',
            'exterior_color' => 'required',
            'drive_train' => 'required',
            'trim' => 'required',
            'mileage' => 'required',
            'vin' => 'required',
            'price' => 'required',
            'country' => 'required',
            'state' => 'required',
            'city' => 'required',
            'area' => 'required',
            'address' => 'required',
            'postal_code' => 'required',
            'latitude' => 'required',
            'longitude' => 'required',
            'condition' => 'required',
        ]);

        $details = Listing::where('id',$id)->first();
        if($request->og_image){
            $og_image = rand().'.'.$request->og_image->extension();
            if(file_exists('storage/og_image/'.$details->og_image)){
                unlink('storage/og_image/'.$details->og_image);
            }
            $request->og_image->storeAs('public/og_image/',$og_image);
        }else{
            $og_image = $details->og_image;
        }

        if($request->car_image){
            $car_image = array();
            foreach($request->car_image as $item){
                $image_name = rand().'.'.$item->getClientOriginalExtension();
                array_push($car_image, $image_name);
                $item->storeAs('public/listing_image/',$image_name);
            }
            if($details->car_image){
                $new_array = array_merge(json_decode($details->car_image),$car_image);
                $listing_image = json_encode($new_array);
            }else{
                $listing_image = json_encode($car_image);
            }
        }else{
            $listing_image = $details->car_image;
        }

        if($request->video_file && $request->flexRadioDefault == 'file'){
            $file_name = rand().'.'.$request->video_file->getClientOriginalExtension();
            if($details->video_file != '' && file_exists('storage/promo_video/'.$details->video_file)){
                unlink('storage/promo_video/'.$details->video_file);
            }
            $request->video_file->storeAs('public/promo_video/',$file_name);
        }else{
            $file_name = $details->video_file;
        }

        if($request->flexRadioDefault == 'link'){
            $video_link = $request->video_link;
            if($details->video_file && file_exists('storage/promo_video/'.$details->video_file)){
                unlink('storage/promo_video/'.$details->video_file);
            }
        }

        $data = array (
            'user_id' => user('id'),
            'title' => $request->listing_title,
            'sub_title' => $request->sub_title,
            'description' => $request->description,
            'brand' => $request->brand,
            'model' => $request->model,
            'year' => $request->year,
            'car_type' => $request->car_type,
            'transmission' => $request->transmission,
            'fuel_type' => $request->fuel_type,
            'engine_size' => $request->engine_size,
            'cylinder' => $request->cylinder,
            'exterior_color' => $request->exterior_color,
            'interior_color' => $request->interior_color,
            'drive_train' => $request->drive_train,
            'mileage' => $request->mileage,
            'trim' => $request->trim,
            'vin' => $request->vin,
            'status' => $request->status,
            'price' => $request->price,
            'discount_price' => $request->discount_price,
            'country' => $request->country,
            'state' => $request->state,
            'city' => $request->city,
            'area' => $request->area,
            'address' => $request->address,
            'postal_code' => $request->postal_code,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'condition' => $request->condition,
            'meta_title' => $request->meta_title,
            'meta_keyword' => $request->meta_keyword,
            'meta_description' => $request->meta_description,
            'og_title' => $request->og_title,
            'canonical_url' => $request->canonical_url,
            'og_description' => $request->og_description,
            'json_id' => $request->json_id,
            'og_image' => $og_image,
            'car_image' => $listing_image,
            'video_link' => $video_link??'',
            'video_file' => $file_name??'',

        );

        Listing::where('id', $id)->update($data);
        Toastr::success(get_phrase('Listing Update Successfully'), get_phrase('Success'));
        return redirect('customer/my-listings');

    }

    // listing image delete
    public function listing_image_delete($id, $image){
        $details = Listing::where('id', $id)->first();
        $old_array = json_decode($details->car_image);
        if(file_exists('storage/listing_image/'.$image)){
            unlink('storage/listing_image/'.$image);
        }
        $new_array = array_values(array_diff($old_array, [$image]));
        Listing::where('id', $id)->update(['car_image' => json_encode($new_array)]);
        return true;
    }

    // hide and active listing
    public function listing_active($id, $action){
        if($action == 'active'){
            Listing::where('id', $id)->update(['status' =>1, 'visiblity' => 'visible']);
        }else{
            Listing::where('id', $id)->update(['status' =>0, 'visiblity' => 'hidden']);
        }
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // listing filter 
    public function listing_filter(Request $request){
        $listing = Listing::where('user_id', user('id'));
        if($request->brand != 'all'){
            $listing = $listing->where('brand', $request->brand);
        }
        if($request->model != 'all'){
            $listing = $listing->where('model', $request->model);
        }
        if($request->visibility != 'all'){
            $listing = $listing->where('status', $request->visibility);
        }
        $page_data['listings'] = $listing->paginate(5);
        return view('user.my_listings', $page_data);
    }

    // remove listing
    public function remove_listing($id){
        $listing = Listing::where('id', $id)->first();
        // dd(isset($listing->video_file));
        if(isset($listing->video_file) && $listing->video_file != ''){
            unlink('storage/promo_video/'.$listing->video_file);
        }
        if(isset($listing->og_image) && file_exists('storage/og_image/'.$listing->og_image)){
            unlink('storage/og_image/'.$listing->og_image);
        }
        if(isset($listing->car_image)){
            foreach(json_decode($listing->car_image) as $item){
                if(isset($item) && file_exists('storage/listing_image/'.$item)){
                    unlink('storage/listing_image/'.$item);
                }
            }
        }
        $listing = Listing::where('id', $id)->delete();
        Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    public function wishlist_toggle($id){
        $data['user_id'] = user('id');
        $data['listing_id'] = $id;
        $data['created_at'] = Carbon::now(get_settings('timezone'));
        $data['updated_at'] = Carbon::now(get_settings('timezone'));
        $wishlist = Wishlist::where('user_id', user('id'))->where('listing_id', $id)->first();
        if($wishlist){
            Wishlist::where('user_id', user('id'))->where('listing_id', $id)->delete();
            return false;
        }else{
            Wishlist::insert($data);
            return true;          
        }
    }

    public function delete_wishlist($id){
        Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
        Wishlist::where('id', $id)->delete();
        return redirect()->back();
    }

    // customer subscription 
    public function subscription(){
        $page_data['package'] = Package::where('id', user('package'))->first();
        return view('user.subscription', $page_data);
    }

    // appointment schedules
    public function appointment_schedules(){
        $page_data['schedules'] = Schedule::where('user_id', user('id'))->paginate(10);
        return view('user.schedules', $page_data);
    }

    // create appointment schedules 
    public function create_schedule(){
        return view('user.create_schedules');
    }

    // post appointment schedules
    public function schedule_post(Request $request){
        $data = array(
            'user_id' => user('id'),
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'note' => $request->note,
            'weekly_schedule' => json_encode($request->days),
            'status' => $request->status,
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone'))
        );
        Schedule::insert($data);
        Toastr::success(get_phrase('Created Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // changing status
    public function change_status($id){
        $schedule = Schedule::where('id', $id);
        if($schedule->first()->status == 'active'){
            $schedule->update(['status'=>'deactivate']);
        }else{
            $schedule->update(['status'=>'active']);
        }
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // delete schedule
    public function remove_schedule($id){
        Schedule::where('id', $id)->delete();
        Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // edit schedule
    public function edit_schedule($id){
        $page_data['schedule'] = Schedule::where('id', $id)->first();
        return view('user.edit_schedule', $page_data);
    }

    // edit schedule post
    public function edit_schedule_post(Request $request, $id){
        $data = array(
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'note' => $request->note,
            'weekly_schedule' => json_encode($request->days),
            'status' => $request->status,
            'created_at' => Carbon::now(get_settings('timezone')),
            'updated_at' => Carbon::now(get_settings('timezone'))
        );
        Schedule::where('id', $id)->update($data);
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // review from
    public function review($action, $agent_id, $review_id){
        if($action == 'create'){
            $page_data['agent_id'] = $agent_id;
            $page_data['review_id'] = $review_id;
            return view('fontend.write_review', $page_data);
        }
    }

    // post rating
    public function post_rating(Request $request){
      
        $exist = Review::where('user_id', user('id'))->where('agent_id', $request->agent_id)->where('star','!=', 0)->first();
   
        if($exist && $request->rating != 0){
            Toastr::error(get_phrase('Already Given'), get_phrase('Alert'));
            return redirect()->back();
        }
        if($request->review_id == 0){
            $star = $request->rating;
        }else{
            $star = 0;
        }
        $data['user_id'] = user('id');
        $data['agent_id'] = $request->agent_id;
        $data['details'] = $request->details;
        $data['star'] = $star;
        $data['review_id'] = $request->review_id;
        $data['created_at'] = Carbon::now(get_settings('timezone'));
        $data['updated_at'] = Carbon::now(get_settings('timezone'));
        Review::insert($data);
        if($request->rating == 0){
            Toastr::success(get_phrase('Reply Successfully'), get_phrase('Success'));
        }else{
            Toastr::success(get_phrase('Rated Successfully'), get_phrase('Success'));
        }
        return redirect()->back();
    }

    // edit review
    public function edit_review($id, $star){
        $page_data['review'] = Review::where('id', $id)->first();
        $page_data['star'] = $star;
        return view('fontend.edit_review', $page_data);
    }

    // update review
    public function update_review(Request $request, $id){
        $data['user_id'] = $request->user_id;
        $data['agent_id'] = $request->agent_id;
        $data['details'] = $request->details;
        $data['star'] = $request->rating;
        $data['review_id'] = $request->review_id;
        $data['updated_at'] = Carbon::now(get_settings('timezone'));
        Review::where('id', $id)->update($data);
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    public function cancel_subscription($id){
        $subscription = Subscription::where('user_id', user('id'))->orderBy('id', 'DESC')->first();
        if($subscription->status == 1){
            $data['status'] = 0;
            Subscription::where('id', $subscription->id)->update($data);
            Toastr::success(get_phrase('Cancel Successfully'), get_phrase('Success'));
        }else{
            Toastr::success(get_phrase('Something Wrong'), get_phrase('Success'));
        }
        return redirect()->back();
    }

    public function cancel_modal($id){
        $page_data['id'] = $id;
        return view('user.confirm_modal', $page_data);
    }











}
