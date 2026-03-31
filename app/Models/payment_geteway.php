<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Mail;

class payment_geteway extends Model
{
    use HasFactory;
    protected $table = 'payment_geteways';

    public static function add_payment_success($identifier, $currency){
        $payment_details = session('payment_details');

        $agent = array(
            'is_agent' => 1,
            'package' => $payment_details['items'][0]['id']
        );
        User::where('id', user('id'))->update($agent);

        $data = array (
            'user_id' => user('id'),
            'package_id' => $payment_details['items'][0]['id'],
            'paid_amount' => $payment_details['items'][0]['price'],
            'payment_method' => $identifier,
            'expire_date' => $payment_details['custom_field']['end_date'],
            'status' => 1,
            'subscription_payment_id' => $payment_details['items'][0]['id'],
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        );
        $insert = Subscription::insert($data);
        if($insert){
            Config(['mail.mailers.smtp.transport' => get_settings('smtp_protocol')]);
            Config(['mail.mailers.smtp.host' => get_settings('smtp_host')]);
            Config(['mail.mailers.smtp.port' => (int)get_settings('smtp_port')]);
            Config(['mail.mailers.smtp.encryption' => get_settings('smtp_crypto')]);
            Config(['mail.mailers.smtp.username' => get_settings('smtp_user')]);
            Config(['mail.mailers.smtp.password' => get_settings('smtp_pass')]);
            Config(['mail.from.address' =>get_settings('smtp_from_email')]);
            Config(['mail.from.name' => get_settings('system_title')]);

            $user = User::where('id', user('id'))->first();
            $data['to'] = $user->email;
            $data['subject'] = get_phrase('Payment confirmation');
            $page_data['body'] = get_phrase('Your subscribe has been completed');
            try {
                Mail::send('email_template', $page_data, function($message) use ($data){
                    $message->to($data['to']);
                    $message->subject($data['subject']);
                });
                Toastr::success(get_phrase('Subscribe successfully'), get_phrase('Success'));
                return redirect('customer/appointments/agent');
            } catch (\Exception $e) {
                Toastr::error(get_phrase('Failed to send email. Please try again.'), get_phrase('Error'));
                return redirect('customer/appointments/agent');
            }
            Toastr::success(get_phrase('Subscribe successfully'), get_phrase('Success'));
            return redirect('customer/appointments/agent');
        }else{
            Toastr::error(get_phrase('Payment Fail'), get_phrase('Error'));
            return redirect()->back();
        }
    }
}
