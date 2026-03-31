<!DOCTYPE html>
<html>
<head>
    <title>{{get_settings('system_title')}}</title>
</head>
<body>
<div class="email-container" style="background-color: #D5D9E2; padding: 40px 0;">
<table class="table-content" style=" background-color: #ffffff; box-shadow: rgba(100, 100, 111, 0.2) 0px 7px 29px 0px; padding: 45px 0px 34px 0px ; border-radius: 24px;  margin: auto; width: 600px;">
    <tbody>
        <tr>
            <td>
                <div class="inner-content">
                   <div class="inner-content-top">            
                        <div class="feature-item" style=" text-align: center; margin:0 15px 15px 15px;">
                            <img style="width:170px;  margin: 8px 0;" src="https://creativeitem.com/tests/email/assets/image/icon-positive-vote-1.png" alt="image">
                             <div class="feature-text" style="margin-bottom:27px;">
                                  {{$body}}
                             </div>
                        </div>
                   </div>
                </div>
            </td>
        </tr>        
        <tr>
            <td style="font-size: 15px; padding:0 15px; text-align:center; font-weight: 500; color: #A1A5B7;font-family:Arial,Helvetica,sans-serif">                            
              <p> © {{get_phrase('Copyright')}} {{get_settings('system_title')}}. {{get_phrase('All rights reserved')}}.</p>                         
            </td>
        </tr>
    </tbody>
</table>
</div>
</body>
</html>