<?php

namespace App\Http\Controllers;

use App\Models\Currency;
use App\Models\Package;
use Illuminate\Http\Request;
use App\Models\payment_gateway\Paypal;
use App\Models\payment_geteway;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{

    public function payment_settings(){
        $page_data['payment_gateways'] = payment_geteway::get();
        return view('payment.payment_gateways', $page_data);
    }

    public function payment_gateway_edit($id){
        $page_data['payment_gateway'] = Payment_geteway::where('id', $id)->first();
        $page_data['currency'] = Currency::get();
        return view('payment.payment_gateway_edit', $page_data);
    }

    function payment_gateway_update($id, Request $request){
        $keys = array();
        $all_data = $request->all();        
        unset($all_data['_token']);
        $data['keys'] = json_encode($all_data);
        $currency['currency'] = $request->currency;
        Payment_geteway::select('currency')->where('id', $id)->update($currency);
        Payment_geteway::where('id', $id)->update($data);
        Toastr::success(get_phrase('Payment gateway has been updated'), get_phrase('Success'));
        return redirect('admin/payment/settings');
    }

    public function payment_gateway_status($id){
        $query = Payment_geteway::where('id', $id);
        if($query->value('status') == 1){
            $query->update(['status' => 0]);
        }else{
            $query->update(['status' => 1]);
        }
        Toastr::success(get_phrase('Success'), get_phrase('Payment gateway status changed successfully'));
        return redirect()->back();
    }

    function payment_gateway_environment($id){
        $query = Payment_geteway::where('id', $id);
        if($query->value('test_mode') == 1){
            $query->update(['test_mode' => 0]);
        }else{
            $query->update(['test_mode' => 1]);
        }
        Toastr::success(get_phrase('Success'), get_phrase('Payment gateway environment changed successfully'));
        return redirect()->back();
    }

    function index(Request $request, $id){
        $package = Package::where('id', $id)->first();

        $interval = strtolower($package->interval);
        if($interval == 'monthly'){
            $expireDate = Carbon::now()->addMonths($package->duration);
        }elseif($interval == 'yearly'){
            $expireDate = Carbon::now()->addYears($package->duration);
        }elseif($interval == 'days'){
            $expireDate=Carbon::now()->addDays($package->duration);
        }

        $desiredTimeZone = get_settings('timezone');
        date_default_timezone_set($desiredTimeZone);
        $payment_details = [
            'items' =>[
                [
                    'id' => $package->id,
                    'title' => $package->name,
                    'subtitle' => 0,
                    'price' => $package->price,
                    'discount_price' => 0,
                    'discount_percentage' => 0
                ]
            ],
            'custom_field' => [
                'start_date' => date('Y-m-d H:i:s', time()),
                'end_date' => $expireDate,
            ],
            'success_method' => [
                'model_name' => 'Payment_geteway',
                'function_name' => 'add_payment_success'
            ],
            'tax' => 0,
            'coupon' => null,
            'payable_amount' => $package->price,
            'cancel_url' => route('pricing'),
            'success_url' => route('payment.success', ''),
        ];

        $request->session()->put('payment_details', $payment_details);

        $payment_details = session('payment_details');
        if(!$payment_details || !is_array($payment_details) || count($payment_details) <= 0){
            Toastr::error(get_phrase('Payment not configured yet'), get_phrase('Retry'));
            return redirect()->back();
        }
        if($payment_details['payable_amount'] <= 0){
            Toastr::error(get_phrase('Payable amount cannot be less than 1'), get_phrase('Retry'));
            return redirect()->to($payment_details['cancel_url']);
        }

        $page_data['payment_details'] = $payment_details;
        $page_data['payment_gateways'] = DB::table('payment_geteways')->get();
        return view('payment.index', $page_data);
    }

    function show_payment_gateway_by_ajax($identifier){
        $page_data['payment_details'] = session('payment_details');
        $page_data['payment_gateway'] = DB::table('payment_geteways')->where('identifier', $identifier)->first();
        return view('payment.'.$identifier.'.index', $page_data);
    }

    function payment_success($identifier, Request $request){
        $payment_details = session('payment_details');
        $payment_gateway = DB::table('payment_geteways')->where('identifier', $identifier)->first();
        $model_name = $payment_gateway->model_name;
        $model_full_path = str_replace(' ', '', 'App\Models\payment_gateway\ '.$model_name);

        $status = $model_full_path::payment_status($identifier, $request->all());

        if($status === true){
            $success_model = $payment_details['success_method']['model_name'];
            $success_function = $payment_details['success_method']['function_name'];    

            $model_full_path = str_replace(' ', '', 'App\Models\ '.$success_model);

            return $model_full_path::$success_function($identifier, $payment_gateway->currency);
        }else{
            Toastr::error(get_phrase('Payment failed! Please try again.'), get_phrase('Retry'));
            redirect()->to($payment_details['cancel_url']);
        }
    }



    function payment_create($identifier){
        $payment_details = session('payment_details');
        $payment_gateway = DB::table('payment_geteways')->where('identifier', $identifier)->first();
        $model_name = $payment_gateway->model_name;
        $model_full_path = str_replace(' ', '', 'App\Models\payment_gateway\ '.$model_name);
        $created_payment_link= $model_full_path::payment_create($identifier);
        return redirect()->to($created_payment_link);
    }









}
