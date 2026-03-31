<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Blogcategory;
use App\Models\City;
use App\Models\ContactUs;
use App\Models\Country;
use App\Models\Currency;
use App\Models\Faq;
use App\Models\FrontendSettings;
use App\Models\Language;
use App\Models\Listing;
use App\Models\Listing_element;
use App\Models\Package;
use App\Models\Payment_geteway;
use App\Models\SeoMetaTag;
use App\Models\State;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use DateTimeZone;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class AdminController extends Controller
{
   //Blog categories start from here
   public function blogCategoryList()
   {
       $blog_categories = BlogCategory::all();
       $page_data['blog_categories'] = $blog_categories;
       return view('admin.blog_category.blog_category_list', $page_data);
   }

   public function createBlogCategory()
   {
       return view('admin.blog_category.add_blog_category');
   }

   public function blogCategoryCreate(Request $request)
   {
        $validatedData = $request->validate([
            'title' => 'required',
            'subtitle' => 'required',
        ]);
       $data=$request->all();
       $blogCategory=new BlogCategory;
       $blogCategory['title']=$data['title'];
       $blogCategory['subtitle']=$data['subtitle'];
       $blogCategory['slug']=Str::of($data['title'])->slug('-');

       $blogCategory->save();
       Toastr::success(get_phrase('Category Create Successfully'), get_phrase('Success'));
       return redirect()->back();
   }

   public function editBlogCategory($id='')
   {
       $page_data['blog_category'] = BlogCategory::find($id);
       return view('admin.blog_category.edit_blog_category', $page_data);
   }

   public function blogCategoryUpdate(Request $request, $id='')
   {
       $data = $request->all();

       unset($data['_token']);

       BlogCategory::where('id', $id)->update($data);    
       Toastr::success(get_phrase('Blog category updated successfully'), get_phrase('Success'));
       return redirect()->back();
   }

   public function blogCategoryDelete($id='')
   {
       $blog_category = BlogCategory::find($id);
       $blog_category->delete();
       Toastr::error(get_phrase('You have successfully deleted blog category.'), get_phrase('Success'));
       return redirect()->back();
   }


   //Blogs start from here
   public function blogList()
   {
       $blogs = Blog::all();
       $page_data['blogs'] = $blogs;
       $blog_categories = Blogcategory::all();
       $page_data['blog_categories'] = $blog_categories;
       return view('admin.blogs.blog_list', $page_data);
   }


   public function createBlogs()
   {
       $blog_categories = BlogCategory::all();
       $page_data['blog_categories'] = $blog_categories;
       return view('admin.blogs.add_blog', $page_data);
   }

   public function blogsCreate(Request $request)
   {
        $validatedData = $request->validate([
            'blog_category_id' => 'required',
            'title' => 'required',
            'description' => 'required',
            'keywords' => 'required',
        ]);
       $data=$request->all();
       if (isset($data['is_popular'])) {
           $is_popular = $request->is_popular;
       } else {
           $is_popular = 0;
       }

       $blog=new Blog;
       $blog['blog_category_id'] = $data['blog_category_id'];
       $blog['user_id'] = auth()->user()->id;
       $blog['title'] = $data['title'];
       $blog['description'] = $data['description'];
       $blog['is_popular'] = $is_popular;
       $blog['status'] = 1;
       $blog['keywords'] = $data['keywords'];
       $blog['meta_title'] = $data['meta_title'];
       $blog['meta_keywords'] = $data['meta_keywords'];
       $blog['meta_description'] = $data['meta_description'];
       $blog['og_title'] = $data['og_title'];
       $blog['og_description'] = $data['og_description'];
       $blog['json_ld'] = $data['json_ld'];
       $blog['canonical'] = $data['canonical'];

       if(!empty($data['thumbnail'])){

           $thumbnailName = time().'.'.$data['thumbnail']->extension();

           $data['thumbnail']->storeAs('public/blogs',$thumbnailName);
           
           $blog['thumbnail']  = $thumbnailName;
       } else {
           $blog['thumbnail'] = '';
       }
       if(!empty($data['og_image'])){

           $thumbnailName = time().'.'.$data['og_image']->extension();

           $data['og_image']->storeAs('public/seo/',$thumbnailName);
           
           $blog['og_image']  = $thumbnailName;
       } else {
           $blog['og_image'] = '';
       }
     
       $blog->save();
       Toastr::success(get_phrase('Blog added successfully'), get_phrase('Success'));
       return redirect('admin/blogs');
   }

   public function editBlog($id='')
   {
       $blog_categories = BlogCategory::all();
       $page_data['blog_categories'] = $blog_categories;
       $blog = Blog::find($id);
       $page_data['blog'] = $blog;
       return view('admin.blogs.edit_blog', $page_data);
   }

   public function blogUpdate(Request $request, $id='')
   {
       $data = $request->all();
       $blog = Blog::find($id);
       if(!empty($data['thumbnail'])){
           $randome_name = rand();
           $thumbnail = $randome_name.'.'.$request->thumbnail->getClientOriginalExtension();
           $request->thumbnail->storeAs('public/blogs',$thumbnail);
           if(isset($request->old_thumbnail) && file_exists('storage/blogs/'.$request->old_thumbnail)){
               unlink('storage/blogs/'.$request->old_thumbnail);
           }
       }else{
           $thumbnail = $request->old_thumbnail;
       }

       if(!empty($data['og_image'])){
           $randome_name = rand();
           $attachment = $randome_name.'.'.$request->og_image->getClientOriginalExtension();
           $request->og_image->storeAs('public/seo',$attachment);
           if(isset($request->old_og_image) && file_exists('storage/seo/' . $request->old_og_image)){
               unlink('storage/seo/' . $request->old_og_image);
           }
       
       }else{
           $attachment = $request->old_og_image;
       }


       if (isset($data['is_popular'])) {
           $data['is_popular'] = $request->is_popular;
       } else {
           $data['is_popular'] = 0;
       }

       Blog::where('id', $id)->update([
           'blog_category_id' => $data['blog_category_id'],
           'user_id' => auth()->user()->id,
           'title' => $data['title'],
           'description' => $data['description'],
           'is_popular' => $data['is_popular'],
           'status' => $blog->status,
           'keywords' => $data['keywords'],
           'thumbnail' => $thumbnail,
           'meta_title' => $data['meta_title'],
           'meta_keywords' => $data['meta_keywords'],
           'meta_description' => $data['meta_description'],
           'og_title' => $data['og_title'],
           'og_description' => $data['og_description'],
           'json_ld' => $data['json_ld'],
           'canonical' => $data['canonical'],
           'og_image' => $attachment,
       ]);
       Toastr::success(get_phrase('Blog updated successfully'), get_phrase('Success'));
       return redirect('admin/blogs');
   }

   public function blogStatusUpdate($id='', $status='')
   {
       $blog = Blog::find($id);
       Blog::where('id', $id)->update([
           'status' => $status,
       ]);
       Toastr::success(get_phrase('Status updated successfully.'), get_phrase('Success'));
       return redirect()->back();
   }

   public function blogDelete($id='')
   {
       $blog = Blog::find($id);

       $thumbnailPathName = 'storage/blogs/'.$blog->thumbnail;
       $ogPathName = 'storage/seo/'.$blog->og_image;

       if($blog->thumbnail && file_exists($thumbnailPathName)){
           unlink($thumbnailPathName);
       }
       if($blog->og_image && file_exists($ogPathName)){
           unlink($ogPathName);
       }

       $blog->delete();
       Toastr::success(get_phrase('Blog deleted successfully.'), get_phrase('Success'));
       return redirect()->back();
   }
    //state
    
    function AddStatesModal()
    {
        $page_data = array();
        $countries=Country::all();
        $page_data['countries']=$countries;
        return view('admin.state.add_state', $page_data);
    }

    function AddStatesModalPost(Request $request)
    {
        if ($request->hasFile('thumbnail')) {
            $imageName = rand();
            $imageExtension = $request->thumbnail->getClientOriginalExtension();
            $image = $imageName . '.' . $imageExtension;
            $request->thumbnail->storeAs('public/state',$image);
            $data_image['thumbnail'] = $image;
        } else {
            $image = "";
        }
        $data=$request->all();
        $newState=new State;
        $newState['country_id']=$data['country_id'];
        $newState['title']=$data['title'];
        $newState['thumbnail']=$image;
        $newState['slug']=Str::of($data['title'])->slug('-');
        $newState->save();
        Toastr::success(get_phrase('State added Successfully'), get_phrase('Success'));
        return redirect()->back();

    }
    

    function EditStatesModal($id)
    {
        $page_data = array();
        $state=State::find($id);
        $countries=Country::all();
        $page_data['countries']=$countries;
        $page_data['state']=$state;
        return view('admin.state.edit_state', $page_data);
    }

    function EditStatesModalPost(Request $request)
    {
        //  Thumbnail Image
        if($request->thumbnail){
            $randome_name = rand();
            $attachment = $randome_name.'.'.$request->thumbnail->getClientOriginalExtension();
            $request->thumbnail->storeAs('public/state/'.$attachment);
            if($request->old_thumbnail && file_exists('storage/state/'.$request->old_thumbnail)){
                unlink('storage/state/'.$request->old_thumbnail);
            }
        }else{
            $attachment = $request->old_thumbnail;
        }
        $data=$request->all();
        $updateState=State::find($data['id']);
        $updateState['country_id']=$data['country_id'];
        $updateState['title']=$data['title'];
        $updateState['thumbnail']= $attachment;
        $updateState->save();
        Toastr::success(get_phrase('State updated Successfully'), get_phrase('Success'));
        return redirect()->back();

    }

    function DeleteState($id)
    {
        $state = State::find($id)->first();
        if($state->thumbnail && file_exists('storage/state/'.$state->thumbnail)){
            unlink('storage/state/'.$state->thumbnail);
        }
        State::find($id)->delete();
        Toastr::success(get_phrase('State deleted Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    //city

    function ListOfCities()
    {
        $page_data = array();
        $states=State::all();
        $countries=Country::all();
        $cities=City::all();
        $page_data['states']=$states;
        $page_data['countries']=$countries;
        $page_data['cities']=$cities;

        return view('admin.city.index', $page_data);
    }

    function AddCitiesModal()
    {
        $page_data = array();
        $countries=Country::all();
        $states=State::all();
        $page_data['countries']=$countries;
        $page_data['states']=$states;
        return view('admin.city.add_city', $page_data);
    }

    function AddCitiesModalPost(Request $request)
    {
        $data=$request->all();
        $newCity=new City;
        $newCity['country_id']=$data['country_id'];
        $newCity['state_id']=$data['state_id'];
        $newCity['title']=$data['title'];
        $newCity['slug']=Str::of($data['title'])->slug('-');
        $newCity->save();
        Toastr::success(get_phrase('City added Successfully'), get_phrase('Success'));
        return redirect()->back();

    }

    function EditCitiesModal($id)
    {
        $page_data = array();
        $city=City::find($id);
        $countries=Country::all();
        $states=State::all();
        $page_data['countries']=$countries;
        $page_data['city']=$city;
        $page_data['states']=$states;
        return view('admin.city.edit_city', $page_data);
    }

    function EditCitiesModalPost(Request $request)
    {
        $data=$request->all();
        $updateCity=City::find($data['id']);
        $updateCity['country_id']=$data['country_id'];
        $updateCity['state_id']=$data['state_id'];
        $updateCity['title']=$data['title'];
        $updateCity->save();
        Toastr::success(get_phrase('City updated Successfully'), get_phrase('Success'));
        return redirect()->back();

    }

    function DeleteCities($id)
    {
        City::find($id)->delete();
        Toastr::success(get_phrase('City deleted Successfully'), get_phrase('Success'));
        return redirect()->back();
    }
    public function get_state_by_country(Request $request)
     {

         $data = $request->all();
         $states = State::where('country_id', $data['country_id'])->get();
         $no_state="No State Found";

         if(count($states)>0)
         {
            foreach ($states as $state)
            echo '<option value="' . $state->id . '">' . $state->title . '</option>';
         }
         else{

            echo '<option value="">'.$no_state.'</option>';
         }


     }
    // customer
    public function customerList(Request $request)
    {
        $page_data=array();

        $search = $request['search'] ?? "";

        if($search != "") {

            $customers = User::where(function ($query) use($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                        ->where('role', 2)
                        ->where('is_customer', 1)
                        ->where('is_agent', 0);
                })->orWhere(function ($query) use($search) {
                    $query->where('email', 'LIKE', "%{$search}%")
                        ->where('role', 2)
                        ->where('is_customer', 1)
                        ->where('is_agent', 0);
                })->paginate(10);

        } else {
            $customers = User::where('role',2)->where('is_customer',1)->where('is_agent', 0)->paginate(10);
        }

        $page_data['customers']=$customers;
        $page_data['search'] = $search;
        
        return view('admin.user.customer.customer_list',$page_data);
    }

    public function createCustomerModal()
    {
        return view('admin.user.customer.add_customer');
    }

    public function adminCustomerCreate(Request $request)
    {
        $data = $request->all();

        $customer= new User;
        $customer['name']=$data['name'];
        $customer['email']=$data['email'];
        $customer['password']= Hash::make($data['password']);

        $address['country'] = $request->country;
        $address['state'] = !empty($request->state) ? $request->state : '';
        $address['address_line'] = $request->address_line;
        $address['zip_code'] = !empty($request->zip_code) ? $request->zip_code : '';
        $customer['address'] = json_encode($address);
        $customer['image'] = 0;
        $customer['is_agent'] = 0;

        $customer['phone']=$data['phone'];
        $customer['role']= 2;
        $customer['archive']= 1;
        $customer['email_verified_at']= now();
        $customer['is_customer']=1;
        $customer->save();
        Toastr::success(get_phrase('Customer Added Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    public function editCustomerModal($id)
    {
        $user = User::find($id);
        $page_data['user']=$user;
        return view('admin.user.customer.edit_customer',$page_data);
    }

    public function customerUpdate(Request $request,$id)
    {
        $data = $request->all();

        $customer= User::find($id);
        $customer['name']=$data['name'];

        $address['country'] = $request->country;
        $address['state'] = !empty($request->state) ? $request->state : '';
        $address['address_line'] = $request->address_line;
        $address['zip_code'] = !empty($request->zip_code) ? $request->zip_code : '';
        $customer['address'] = json_encode($address);

        $customer['phone']=$data['phone'];
        $customer->save();
        Toastr::success(get_phrase('Customer Edited Successfully'), get_phrase('Success'));
        return redirect()->back();

    }

    public function adminCustomerDelete($id)
    {
        $user = User::find($id)->delete();
        Toastr::success(get_phrase('Customer deleted Successfully'), get_phrase('Success'));
        return redirect()->back();
    }
    //Admin Archive User
    
    public function adminCustomerArchive($id){
        $update = User::where('id', $id)->update(['archive' => 0]);
        if($update){
            Toastr::success(get_phrase('User Deactivated successfully.'), get_phrase('Success'));
            return redirect()->back()->with('message', 'User Deactivated successfully.');
        }
    }
    public function activateUser($id){
        $update = User::where('id', $id)->update(['archive' => 1]);
        if($update){
            Toastr::success(get_phrase('User activated successfully.'), get_phrase('Success'));
            return redirect()->back();
        }
    }


    public function adminCustomerToAgent($id)
    {
        $customer = User::find($id);
        $customer['is_agent']=1;
        $customer->save();
        Toastr::success(get_phrase('Agent Updated successfully'), get_phrase('Success'));
        return redirect()->back();
    }
    // agent

    public function agentList(Request $request)
    {
        $page_data=array();

        $search = $request['search'] ?? "";

        if($search != "") {

            $agents = User::where(function ($query) use($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                        ->where('role', 2)
                        ->where('is_agent', 1)
                        ->orWhere('is_agent', 1);
                })->orWhere(function ($query) use($search) {
                    $query->where('email', 'LIKE', "%{$search}%")
                        ->where('role', 2)
                        ->where('is_agent', 1)
                        ->orWhere('is_agent', 1);
                })->paginate(10);

        } else {
            $agents = User::where('role',2)->where('is_agent', 1)->orWhere('is_agent', 2)->paginate(10);
        }

        $page_data['agents'] = $agents;
        $page_data['search'] = $search;
        return view('admin.user.agent.agent_list',$page_data);
    }

    public function editAgentModal($id)
    {
        $user = User::find($id);
        $page_data['user']=$user;
        return view('admin.user.agent.edit_agent',$page_data);
    }

    public function agentUpdate(Request $request,$id)
    {
        $data = $request->all();

        $agent= User::find($id);
        $agent['name']=$data['name'];
        
        $address['country_code'] = $request->country_code;
        $address['state'] = !empty($request->state) ? $request->state : '';
        $address['addressline'] = $request->addressline;
        $address['zipcode'] = !empty($request->zipcode) ? $request->zipcode : '';
        $agent['address'] = json_encode($address);

        $agent['phone']=$data['phone'];
        $agent->save();
        Toastr::success(get_phrase('Agent Edited Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    public function adminAgentDelete($id)
    {
        $user = User::find($id)->delete();
        Toastr::success(get_phrase('Agent deleted Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    function seoSettings($active_tab="")
    {
        $page_data=array();
        $page_data['seo_meta_tags']= SeoMetaTag::all();
        $page_data['active_tab'] = !empty($active_tab) ? $active_tab : 'Home';

        return view('admin.settings.seo_settings',$page_data);
    }


    function seoUpdate(Request $request, $route="")
    {
        if(!empty($request->all()))
        {

            if($request->og_image){
                $imagename = rand();
                $attachment = $imagename.'.'.$request->og_image->extension();
                $request->og_image->storeAs('public/seo/'.$attachment);
                $data_image['og_image'] = $attachment;
                if (!empty($attachment)) {
                    if ($request->old_og_image && file_exists('storage/seo/'.$request->old_og_image)) {
                        unlink('storage/seo/'.$request->old_og_image);
                    }
                }
                }else{
                    $attachment =  $request->old_og_image;
                }
            
               

            $updateSeo = SeoMetaTag::where('route', $route)->first();
            $updateSeo->title = $request->title;
            $updateSeo->keywords = $request->keywords;
            $updateSeo->description = $request->description;
            $updateSeo->og_title = $request->og_title;
            $updateSeo->og_description = $request->og_description;
            $updateSeo->json_ld = $request->json_ld;
            $updateSeo->canonical = $request->canonical;
            $updateSeo->og_image = $attachment;
            $updateSeo->save();
            $page_data=array();
            $page_data['seo_meta_tags'] = SeoMetaTag::all();
            $page_data['active_tab'] = $route;
            Toastr::success(get_phrase('SEO updated Successfully'), get_phrase('Success'));
            return redirect('admin/settings/seo/'.$route);
        }
        Toastr::success(get_phrase(' Edited Successfully'), get_phrase('Success'));
        return redirect()->back()->with('error', 'Seo update failed');
    }

    public function smtpSettings()
    {
        return view('admin.settings.smtp_settings');
    }

    public function smtpUpdate(Request $request)
    {
        $data = $request->all();



        unset($data['_token']);
        foreach($data as $key => $value){
            if($key == 'smtp_protocol'){
                set_config('MAIL_MAILER', $value);
            }elseif($key == 'smtp_crypto'){
                set_config('MAIL_ENCRYPTION', $value);
            }elseif($key == 'smtp_host'){
                set_config('MAIL_HOST', $value);
            }elseif($key == 'smtp_port'){
                set_config('MAIL_PORT', $value);
            }elseif($key == 'smtp_user'){
                set_config('MAIL_USERNAME', $value);
            }elseif($key == 'smtp_pass'){
                set_config('MAIL_PASSWORD', $value);
            }elseif($key == 'smtp_from_email'){
                set_config('MAIL_FROM_ADDRESS', $value);
            }
            SystemSetting::where('key', $key)->update([
                'key' => $key,
                'value' => $value,
            ]);
        }
        Toastr::success(get_phrase('Smtp settings updated successfully.'), get_phrase('Success'));
        return redirect()->back();
    }

    public function systemSettings()
    {
        $page_data=array();
        $countries=Country::all();
        $timezones = DateTimeZone::listIdentifiers();

        $page_data['countries']=$countries;
        $page_data['timezones']=$timezones;
        return view('admin.settings.system_settings',$page_data);
    }

    public function systemUpdate(Request $request)
    {
        $data = $request->all();

        unset($data['_token']);
        foreach ($data as $key => $value) {
            SystemSetting::where('key', $key)->update([
                'key' => $key,
                'value' => $value,
            ]);
        }
        Toastr::success(get_phrase('System settings updated successfully.'), get_phrase('Success'));
        return redirect()->back();
    }

    // language page view
    public function language_setting_page(){
        $page_data['languages'] = Language::select('name')->groupBy('name')->get();
        return view('admin.settings.language', $page_data);
    }

    // create new language page
    public function create_language(){
        $page_data['title'] = get_phrase('Create Language');
        return view('admin.settings.create_language', $page_data);
    }

    // store language
    public function store(Request $request){
        $active_language = Language::where('name', get_settings('language'))->get();
        foreach($active_language as $value){
            $lang = new Language();
            $lang->name = strtolower($request->name);
            $lang->phrase = $value->phrase;
            $lang->translated = $value->translated;
            $lang->created_at = Carbon::now(get_settings('timezone'));
            $lang->save();
        }        
        Toastr::success(get_phrase('Language Created Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    // language edit page
    public function edit_language($language){
        $page_data['language'] = Language::where('name', $language)->select('name')->groupBy('name')->first();
        return view('admin.settings.edit_language', $page_data);
    }

    // update language name
    public function update_language(Request $request, $language){
        $update = Language::where('name', $language)->update(['name' => strtolower($request->name)]);
        if($update){
            Toastr::success(get_phrase('Language Update Successfully'), get_phrase('Success'));
            return redirect()->back();
        }else{
            Toastr::error(get_phrase('Somthing Wrong'), get_phrase('Retry'));
            return redirect()->back(); 
        }
    }

    // edit the language phrase
    public function edit_phrase($language){
        $page_data['all_phrase'] = Language::where('name', $language)->get();
        $page_data['language'] = $language;
        return view('admin.settings.edit_phrase', $page_data);
    }

    // delete the language
    public function delete_language($language){
        $delete = Language::where('name', $language)->delete();
        if($delete){
            Toastr::success(get_phrase('Language Deleted Successfully'), get_phrase('Success'));
            return redirect()->back();
        }else{
            Toastr::error(get_phrase('Somthing Wrong'), get_phrase('Retry'));
            return redirect()->back(); 
        }
    }

    function update_phrase(Request $request){
        $id = $request->phrase_id;
        $row = Language::where('id', $id)->first();
        $phrase = $row->phrase;
        if(strpos($row->phrase, '____') == true && strpos($request->phrase, '____') == true){
            Language::where('id', $id)->update(['translated' => $request->phrase]);
            echo "true";
        }elseif(strpos($row->phrase, '____') == false){
            Language::where('id', $id)->update(['translated' => $request->phrase]);
            echo "true";
        }else{
            echo "false";
        }
    }

    public function adminPackage()
    {
        $page_data=array();
        $packages = Package::all();
        $page_data['packages']=$packages;

        return view('admin.package.package',$page_data);
    }

    public function createPackage()
    {
        return view('admin.package.add_package');
    }

    public function packageCreate(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:20',
            'price' => 'required',
            'package_type' => 'required',
            'interval' => 'required',
            'duration' => 'required',
            'icon_type' => 'required',
            'description' => 'required',
            'status' => 'required',
        ]);
        $data = array(
            'name' => $request->name,
            'price' => $request->price,
            'status' => $request->status,
            'icon_type' => $request->icon_type,
            'package_type' => $request->package_type,
            'interval' => $request->interval,
            'duration' => $request->duration,
            'description' => $request->description,
            'services' => json_encode($request->services)
        );
        // $data = $request->all();
        Package::insert($data);
        Toastr::success(get_phrase('You have successfully create a packgae.'), get_phrase('Success'));
        return redirect()->back();
    }

    public function editPackage($id)
    {
        $package = Package::find($id);
        $page_data['package']=$package;
        return view('admin.package.edit_package',$page_data);
    }

    public function packageUpdate(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|max:20',
            'price' => 'required',
            'package_type' => 'required',
            'interval' => 'required',
            'duration' => 'required',
            'description' => 'required',
            'icon_type' => 'required',
            'status' => 'required',
        ]);
        $data = array(
            'name' => $request->name,
            'price' => $request->price,
            'status' => $request->status,
            'icon_type' => $request->icon_type,
            'package_type' => $request->package_type,
            'interval' => $request->interval,
            'duration' => $request->duration,
            'description' => $request->description,
            'services' => json_encode($request->services)
        );
        Package::where('id', $id)->update($data);
        Toastr::success(get_phrase('You have successfully update package.'), get_phrase('Success'));
        return redirect()->back();
    }

    public function ListingType(){
        $data['listing_types'] = array();
        $data['param'] = 'car_type';
        return view('admin.listings.listing_type_list', $data);
    }
    public function listings(){
        $data['listings'] = Listing::paginate(10);
        return view('admin.listings.listings', $data);
    }

    public function payment_settings()
    {


        $page_data=array();
        $global_currency = SystemSetting::where('key', 'system_currency')->first()->toArray();
        $global_currency = $global_currency['value'];
        $global_currency_position = SystemSetting::where('key', 'currency_position')->first()->toArray();
        $global_currency_position = $global_currency_position['value'];
        $currencies = Currency::all()->toArray();
        $page_data['global_currency']=$global_currency;
        $page_data['global_currency_position']=$global_currency_position;
        $page_data['currencies']=$currencies;
        $page_data['payment_gateways'] = Payment_geteway::get();

        return view('payment.payment_gateways', $page_data);
    }



    public function update_payment_settings(Request $request)
    {
        $data = $request->all();
        $update_id = $data['method'];
        if ($data['method'] == 'currency') {
            SystemSetting::where('key', 'system_currency')->update([
                'value' =>  $data['global_currency'],
            ]);
            SystemSetting::where('key', 'currency_position')->update([
                'value' =>  $data['currency_position'],
            ]);
        }
        Toastr::success(get_phrase('key has been updated'), get_phrase('Success'));
        return redirect()->route('admin.payment_settings');
    }
   //  Stripe Payment Update
    public function update_stripe_payment(Request $request)
    {
        $data = $request->all();
        $stripeArray = [
           'status' => $data['status'],
           'mode' => $data['mode'],
           'test_key' => $data['test_key'],
           'test_secret_key' => $data['test_secret_key'],
           'public_live_key' => $data['public_live_key'],
           'secret_live_key' => $data['secret_live_key'],
       ];
   
       SystemSetting::where('key', 'stripe')->update([
           'value' => json_encode($stripeArray), 
       ]);
       Toastr::success(get_phrase('Stripe Payment Update Successfully!'), get_phrase('Success'));
       return redirect()->back();
    }
   //  Paypal Payment Update
    public function update_paypal_payment(Request $request)
    {
        $data = $request->all();
        $paypalArray = [
           'status' => $data['status'],
           'mode' => $data['mode'],
           'test_client_id' => $data['test_client_id'],
           'test_secret_key' => $data['test_secret_key'],
           'live_client_id' => $data['live_client_id'],
           'live_secret_key' => $data['live_secret_key'],
       ];
   
       SystemSetting::where('key', 'paypal')->update([
           'value' => json_encode($paypalArray), 
       ]);
       Toastr::success(get_phrase('Paypal Payment Update Successfully!'), get_phrase('Success'));
       return redirect()->back();
    }

    //Blog settings start from here
    public function contactSettings()
    {
        return view('admin.settings.contact_settings');
    }

    public function contactSettingsUpdate(Request $request)
    {
        $data = $request->all();

        $key = 'system_email';
        $value = $data['system_email'];

        if(DB::table('system_settings')->where('key', $key)->get()->count() > 0) {
            SystemSetting::where('key', $key)->update([
                'key' => $key,
                'value' => $value,
            ]);
        } else {
            SystemSetting::create([
                'key' => $key,
                'value' => $value,
            ]);
        }

        $key1 = 'phone';
        $value1 = $data['phone'];

        if(DB::table('system_settings')->where('key', $key1)->get()->count() > 0) {
            SystemSetting::where('key', $key1)->update([
                'key' => $key1,
                'value' => $value1,
            ]);
        } else {
            SystemSetting::create([
                'key' => $key1,
                'value' => $value1,
            ]);
        }

        $key2 = 'address';
        $value2 = $data['address'];

        if(DB::table('system_settings')->where('key', $key2)->get()->count() > 0) {
            SystemSetting::where('key', $key2)->update([
                'key' => $key2,
                'value' => $value2,
            ]);
        } else {
            SystemSetting::create([
                'key' => $key2,
                'value' => $value2,
            ]);
        }
        Toastr::success(get_phrase('Contact settings updated successfully.'), get_phrase('Success'));
        return redirect()->back();
    }
        
    public function faqViews()
    {
        $faqs = Faq::all();
        return view('admin.settings.faq_views', ['faqs' => $faqs]);
    }

    public function faqAdd()
    {
        return view('admin.settings.add_faq');
    }

    public function faqCreate(Request $request)
    {
        $data = $request->all();

        Faq::create($data);
        Toastr::success(get_phrase('You have successfully create a faq.'), get_phrase('Success'));
        return redirect()->back();
    }

    public function faqEdit($id="")
    {
        $faq = Faq::find($id);
        return view('admin.settings.edit_faq', ['faq' => $faq]);
    }

    public function faqUpdate(Request $request, $id="")
    {
        $data = $request->all();

        unset($data['_token']);

        Faq::where('id', $id)->update($data);
        Toastr::success(get_phrase('You have successfully create a faq.'), get_phrase('Success'));
        return redirect()->back();
    }

    public function faqDelete($id='')
    {
        $faq = Faq::find($id);
        $faq->delete();
        Toastr::success(get_phrase('You have successfully delete a faq.'), get_phrase('Success'));
        return redirect()->back();
    }

    //Website settings start from here
    public function websiteSettings()
    {
        return view('admin.settings.website_settings');
    }

    public function websiteUpdate(Request $request)
    {
        $data = $request->all();

        unset($data['_token']);
        foreach ($data as $type => $description) {
            if(DB::table('frontend_settings')->where('type', $type)->get()->count() > 0) {
                FrontendSettings::where('type', $type)->update([
                    'type' => $type,
                    'description' => $description,
                ]);
            } else {
                FrontendSettings::create([
                    'type' => $type,
                    'description' => $description,
                ]);
            }
        }
        Toastr::success(get_phrase('Website settings updated successfully.'), get_phrase('Success'));
        return redirect()->back();
    }


    // Website Logo Add
        public function logoImageAdd(Request $request){
        $validated = $request->all([
            'light_logo' => 'required',
            'dark_logo' => 'required',
            'footer_logo' => 'required',
            'favicon' => 'required',
        ]);
        if($request->light_logo){
            // Frontend Header Logo
            $imagename = rand();
            $logoImage = $imagename.'.'.$request->light_logo->extension();
            $request->light_logo->storeAs('public/logo/',$logoImage);
            $data_image['light_logo'] = $logoImage;
            }else{
                $logoImage = $request->old_light_logo;
            }
            $data = array(
                'type' => $logoImage,
            );
            $image = FrontendSettings::where('type', 'light_logo')->update(['description' => $logoImage]);

            if($image){
            if($request->old_light_logo && file_exists('storage/logo/'.$request->old_light_logo)) {
                unlink('storage/logo/'.$request->old_light_logo);
            }
            
        }
        if($request->dark_logo){
            // Frontend Header Logo
            $imagename = rand();
            $logoImage = $imagename.'.'.$request->dark_logo->extension();
            $request->dark_logo->storeAs('public/logo/',$logoImage);
            $data_image['dark_logo'] = $logoImage;
            }else{
                $logoImage = $request->old_dark_logo;
            }
            $data = array(
                'type' => $logoImage,
            );
            $image = FrontendSettings::where('type', 'dark_logo')->update(['description' => $logoImage]);

            if($image){
            if($request->old_dark_logo && file_exists('storage/logo/'.$request->old_dark_logo)) {
                unlink('storage/logo/'.$request->old_dark_logo);
            }
            
        }
        if($request->footer_logo){
            // Frontend Footer Logo
            $imagename2 = rand();
            $logoImage2 = $imagename2.'.'.$request->footer_logo->extension();
            $request->footer_logo->storeAs('public/logo/',$logoImage2);
            $data_image['footer_logo'] = $logoImage2;
            }else{
                $logoImage2 = $request->old_footer_logo;
            }
            $data = array(
                'type' => $logoImage2,
            );
            $image2 = FrontendSettings::where('type', 'footer_logo')->update(['description' => $logoImage2]);

            if($image2){
                if($request->old_footer_logo && file_exists('storage/logo/'.$request->old_footer_logo)) {
                    unlink('storage/logo/'.$request->old_footer_logo);
                }
            }
        if($request->favicon){
            // Frontend Favicon Logo
            $imagename2 = rand();
            $logoImage2 = $imagename2.'.'.$request->favicon->extension();
            $request->favicon->storeAs('public/logo/',$logoImage2);
            $data_image['favicon'] = $logoImage2;
            }else{
                $logoImage2 = $request->old_favicon;
            }
            $data = array(
                'type' => $logoImage2,
            );
            $image2 = FrontendSettings::where('type', 'favicon')->update(['description' => $logoImage2]);

            if($image2){
                if($request->old_favicon && file_exists('storage/logo/'.$request->old_favicon)) {
                    unlink('storage/logo/'.$request->old_favicon);
                }
            }
            Toastr::success(get_phrase('Logo  Update successfully'), get_phrase('Success'));
            return redirect()->back();
        }
    // Frontend Bannar Image Add 
    public function bannarImageAdd(Request $request){
        $validated = $request->all([
            'bannar_image' => 'required'
        ]);
        if($request->bannar_image){
            // Frontend Bannar Image
            $imagename = rand();
            $bannarImage = $imagename.'.'.$request->bannar_image->extension();
            $request->bannar_image->storeAs('public/bannar/',$bannarImage);
            $data_image['bannar_image'] = $bannarImage;
            }else{
                $bannarImage =  $request->old_bannar_image;
            }
            $data = array(
                'type' => $bannarImage,
            );
        
            $image = FrontendSettings::where('type', 'bannar')->update(['description' => $bannarImage]);
            if($image){
                if($request->bannar_image && file_exists('public/storage/bannar/'.$request->old_bannar_image)){
                    unlink('public/storage/bannar/'.$request->old_bannar_image);
                }
            }
            Toastr::success(get_phrase('Banner Update successfully'), get_phrase('Success'));
            return redirect()->back();
    }
    // Frontend Video Image Add 
    public function videoImageAdd(Request $request){
        $validated = $request->all([
            'video_image' => 'required'
        ]);
        if($request->video_image){
            $imagename = rand();
            $videoImage = $imagename.'.'.$request->video_image->extension();
            $request->video_image->storeAs('public/bannar/',$videoImage);
            $data_image['video_image'] = $videoImage;
            }else{
                $videoImage =  $request->old_video_image;
            }
            $data = array(
                'type' => $videoImage,
            );
        
            $image = FrontendSettings::where('type', 'video_image')->update(['description' => $videoImage]);
            if($image){
            if($request->old_video_image){
                unlink('storage/bannar/'.$request->old_video_image);
            }
            }
            Toastr::success(get_phrase('Video Image Update successfully'), get_phrase('Success'));
            return redirect()->back();
    }

    // conatact page
    public function contact_list(){
        $page_data['contacts'] = ContactUs::get();
        return view('admin.contact.list', $page_data);
    }
    public function delete_contact($id){
        $delete = ContactUs::where('id', $id)->delete();
        if($delete){
            Toastr::success(get_phrase('Contact Delete successfully'), get_phrase('Success'));
            return redirect()->back();
        }else{
            Toastr::error(get_phrase('Somthing Wrong'), get_phrase('Retry'));
            return redirect()->back();
        }
    }

    public function add_listing_type(){
        $data['title'] = get_phrase('listing type');
        return view('admin.listings.add_listing_type', $data);
    }

    public function post_listing_element(Request $request, $param1){
        $validated = $request->validate([
            $param1 => 'required'
        ]);
        $data['element_title'] = $param1;
        $data['element_name'] = $request->$param1;
        $data['created_at'] = Carbon::now(get_settings('timezone'));
        $data['updated_at'] = Carbon::now(get_settings('timezone'));
        Listing_element::insert($data);
        Toastr::success(get_phrase('Added Successfully'), get_phrase('Success'));
        return redirect('admin/listing-element')->with(['param'=>$param1]);
    }

    public function delete_element($id, $param1){
        Listing_element::where('id', $id)->delete();
        Toastr::success(get_phrase('Delete Successfully'), get_phrase('Success'));
        return redirect('admin/listing-element')->with(['param'=>$param1]);
    }

    public function edit_element($id){
        $page_data['details'] = Listing_element::where('id', $id)->first();
        return view('admin.listings.edit_listing_type', $page_data);
    }

    public function update_element(Request $request, $id, $param1){
        Listing_element::where('id', $id)->update(['element_name'=>$request->element_name]);
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect('admin/listing-element')->with(['param'=>$param1]);
    }
    // insert brand logo
    public function brand_logo(Request $request){
        $brand_logo = json_decode(get_frontend_settings('brand_logo'));
        foreach($request->brand as $key => $item){
            $image_name = $key.time().'.jpg';
            array_push($brand_logo, $image_name);
            $item->storeAs('public/brand/',$image_name);
        }

        FrontendSettings::where('type', 'brand_logo')->update(['description'=>json_encode($brand_logo)]);
        Toastr::success(get_phrase('Update Successfully'), get_phrase('Success'));
        return redirect()->back();
    }
    // delete brand logo
    public function delete_logo(Request $request){
        $brand_logo = array();
        foreach(json_decode(get_frontend_settings('brand_logo')) as $key => $item){
            if($request->logo != $item){
                array_push($brand_logo, $item);
            }
        }
        FrontendSettings::where('type', 'brand_logo')->update(['description'=>json_encode($brand_logo)]);
        if(file_exists('storage/brand/'.$request->logo)){
            unlink('storage/brand/'.$request->logo);
        }
        return true;
    }

    public function admin_contact_agent($agent_id){
        $page_data['agent'] = User::where('id', $agent_id)->first();
        return view('admin.listings.contact_agent', $page_data);
    }

    public function admin_contact_agent_post(Request $request){
        Config(['mail.mailers.smtp.transport' => get_settings('smtp_protocol')]);
        Config(['mail.mailers.smtp.host' => get_settings('smtp_host')]);
        Config(['mail.mailers.smtp.port' => get_settings('smtp_port')]);
        Config(['mail.mailers.smtp.encryption' => get_settings('smtp_crypto')]);
        Config(['mail.mailers.smtp.username' => get_settings('smtp_user')]);
        Config(['mail.mailers.smtp.password' => get_settings('smtp_pass')]);
        Config(['mail.from.address' =>get_settings('smtp_from_email')]);
        Config(['mail.from.name' => get_settings('system_title')]);

        $user = User::where('id', $request->agent_id)->first();
        $data['to'] = $user->email;
        $data['subject'] = $request->subject;
        $page_data['body'] = $request->message;
        Mail::send('email_template', $page_data, function($message) use ($data){
            $message->to($data['to']);
            $message->subject($data['subject']);
        });

        Toastr::success(get_phrase('Email Send Successfully'), get_phrase('Success'));
        return redirect()->back();
    }

    public function adminAgentBan($id)
    {
        $agent= User::find($id);
        $agent['is_agent']=2;
        $agent->save();
        return redirect()->back()->with('message',get_phrase('Agent Banned Successfully'));
    }

    public function adminAgentUnban($id)
    {
        $agent= User::find($id);
        $agent['is_agent']=1;
        $agent->save();
        return redirect()->back()->with('message',get_phrase('Ban removed Successfully'));
    }














}
