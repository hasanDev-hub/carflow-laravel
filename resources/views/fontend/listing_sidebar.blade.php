<form action="{{route('listings-filter')}}" id="listing_filter" class="sideBar" method="get">
    <input type="hidden" value="grid" name="view">
    <div class="sideBar-head">
        <h3> {{get_phrase('Filter')}} </h3>
        <a href="{{route('listings',['view'=>'grid'])}}" type="reset" class="reset-text">{{get_phrase('Reset')}}</a>
   </div>
   <ul class="eBar_control">
       <li>
           <div class="eGroup">
               <label for="#" class="form-label">{{get_phrase('Location')}}</label>
               <div class="input-group">
                   <input type="text" class="form-control filter-submit-text" name="location" placeholder="{{$location??get_phrase("New York")}}" aria-label="Recipient's username" aria-describedby="basic-addon2">
                    <span class="input-group-text" id="basic-addon2">
                       <svg width="24" height="23" viewBox="0 0 24 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                       <g filter="url(#filter0_d_233_3226)">
                       <path fill-rule="evenodd" clip-rule="evenodd" d="M12 0.25C12.4142 0.25 12.75 0.58579 12.75 1V2.28169C16.9842 2.64113 20.3589 6.01581 20.7183 10.25H22C22.4142 10.25 22.75 10.5858 22.75 11C22.75 11.4142 22.4142 11.75 22 11.75H20.7183C20.3589 15.9842 16.9842 19.3589 12.75 19.7183V21C12.75 21.4142 12.4142 21.75 12 21.75C11.5858 21.75 11.25 21.4142 11.25 21V19.7183C7.01581 19.3589 3.64113 15.9842 3.28169 11.75H2C1.58579 11.75 1.25 11.4142 1.25 11C1.25 10.5858 1.58579 10.25 2 10.25H3.28169C3.64113 6.01581 7.01581 2.64113 11.25 2.28169V1C11.25 0.58579 11.5858 0.25 12 0.25ZM12 3.75C7.99594 3.75 4.75 6.99594 4.75 11C4.75 15.0041 7.99594 18.25 12 18.25C16.0041 18.25 19.25 15.0041 19.25 11C19.25 6.99594 16.0041 3.75 12 3.75ZM12 8.75C10.7574 8.75 9.75 9.7574 9.75 11C9.75 12.2426 10.7574 13.25 12 13.25C13.2426 13.25 14.25 12.2426 14.25 11C14.25 9.7574 13.2426 8.75 12 8.75ZM8.25 11C8.25 8.92893 9.92893 7.25 12 7.25C14.0711 7.25 15.75 8.92893 15.75 11C15.75 13.0711 14.0711 14.75 12 14.75C9.92893 14.75 8.25 13.0711 8.25 11Z" fill="#7C7C7C"/>
                       </g>
                       <defs>
                       <filter id="filter0_d_233_3226" x="-2.75" y="0.25" width="29.5" height="29.5" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB">
                       <feFlood flood-opacity="0" result="BackgroundImageFix"/>
                       <feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"/>
                       <feOffset dy="4"/>
                       <feGaussianBlur stdDeviation="2"/>
                       <feComposite in2="hardAlpha" operator="out"/>
                       <feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.25 0"/>
                       <feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_233_3226"/>
                       <feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_233_3226" result="shape"/>
                       </filter>
                       </defs>
                        </svg>
                       </span>
                 </div> 
           </div>
       </li>
       <li>
           <div class="eGroup eNtery">
                <label for="#" class="form-label"> {{get_phrase('Condition')}} </label>
                    <div class="input-group">
                    <select name="condition" class="filter-submit form-select nice-control">
                        <option value="new" {{(isset($condition) && $condition == 'new')?'selected':''}}> {{get_phrase('New Car')}} </option>
                        <option value="used" {{(isset($condition) && $condition == 'used')?'selected':''}}> {{get_phrase('Used Car')}} </option>
                    </select>
                    <span class="input-group-text" id="basic-addon2">
                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.25022 0.999779C0.25022 0.807779 0.323191 0.61575 0.470191 0.46975C0.763191 0.17675 1.23823 0.17675 1.53123 0.46975L5.0012 3.93972L8.47117 0.46975C8.76417 0.17675 9.2392 0.17675 9.5322 0.46975C9.8252 0.76275 9.8252 1.23779 9.5322 1.53079L5.5322 5.53078C5.2392 5.82379 4.76417 5.82379 4.47117 5.53078L0.471168 1.53078C0.323168 1.38378 0.25022 1.19178 0.25022 0.999779Z" fill="#7C7C7C"/>
                            </svg>                                                
                        </span>
                    </div>
           </div>
       </li>
   </ul>

   <ul class="eBar_control list-check">
    @foreach (App\Models\Listing_element::where('element_title', 'car_type')->get() as $item)    
        <li>
            <div class="eGroup">
                <div class="form-check filter-submit">
                    <input class="form-check-input" type="radio" name="car_type" value="{{$item->id}}" id="one{{$item->id}}" {{isset($car_type ) && $car_type == $item->id?'checked':''}}>
                    <label class="form-check-label" for="one{{$item->id}}"> {{$item->element_name}} </label>
                </div>
            </div>
        </li>
    @endforeach
   </ul>
       @php
           $max_price1 = App\Models\Listing::max('price');
       @endphp
   <ul class="eBar_control">
        <li>
           <h5> {{get_phrase('Price')}} </h5>
           <div id="price-slider" class="price-filter-range" name="rangeInput"></div>
           <div class="entry_range">
             <input type="number" name="min_price" value="0" min=0 max="{{$max_price1}}" oninput="validity.valid||(value={{$max_price1}});" id="min_price" class="form-control filter-submit" readonly/>
             <input type="number" name="max_price" min=0 max="{{$max_price1}}" oninput="validity.valid||(value={{$max_price1}});" id="max_price" class="form-control"  readonly/>
           </div>
        </li>
       <li>
           <h5> {{get_phrase('Mileage')}} </h5>
           <div id="mileage-slider" class="price-filter-range" name="rangeInput"></div>
           <div class="entry_range">
             <input type="number" name="min_mileage" min=0 max="100" oninput="validity.valid||(value='0');" id="min_mileage" class="form-control"  readonly/>
             <input type="number" name="max_mileage" min=0 max="100" oninput="validity.valid||(value='100');" id="max_mileage" class="form-control"  readonly/>
           </div>
       </li>
   </ul>
</form>

<!-- ... Your HTML code remains unchanged ... -->

<script>
"use strict";
    $('.condition').on('change', function(){
        $('.condition-submit').submit();
    });

    $('.filter-submit').on('change click', function(){
        $('#listing_filter').submit();
    });

    $('.filter-submit-text').on('blur', function(){
        $('#listing_filter').submit();
    });

    $(document).ready(function() {
        var max_price = {{$max_price1}};
        var defaultMinPrice = {{$min_price??0}};
        var defaultMaxPrice = {{$max_price??$max_price1}};
        var submitTimeout;

        $("#min_price").val(defaultMinPrice);
        $("#max_price").val(defaultMaxPrice);

        submitTimeout = setTimeout(function() {
            $("#min_price").val(defaultMinPrice);
            $("#max_price").val(defaultMaxPrice);
        }, 500);

        function updatePriceInputs(min, max) {
            $("#min_price").val(min);
            $("#max_price").val(max);
        }

        $("#price-slider").slider({
            range: true,
            orientation: "horizontal",
            min: 0,
            max: max_price,
            values: [defaultMinPrice, defaultMaxPrice], // Set default values here
            step: 100,
            slide: function (event, ui) {
                if (ui.values[0] == ui.values[1]) {
                    return false;
                }
                updatePriceInputs(ui.values[0], ui.values[1]);
            },
            stop: function(event, ui) {
                // Clear any previous timeouts
                clearTimeout(submitTimeout);
                // Set a new timeout to submit the form after 500 milliseconds
                submitTimeout = setTimeout(function() {
                    document.getElementById('listing_filter').submit();
                }, 500);
            }
        });

        var defaultMin_mileage = {{$min_mileage??0}};
        var defaultMax_mileage = {{$max_mileage??100}};

        $("#min_mileage").val(defaultMin_mileage);
        $("#max_mileage").val(defaultMax_mileage);

        submitTimeout = setTimeout(function() {
            $("#min_mileage").val(defaultMin_mileage);
            $("#max_mileage").val(defaultMax_mileage);
        }, 500);

        function updateMileage(min, max) {
            $("#min_mileage").val(min);
            $("#max_mileage").val(max);
        }

        $("#mileage-slider").slider({
                range: true,
                orientation: "horizontal",
                min: 0,
                max: 100,
                values: [defaultMin_mileage, defaultMax_mileage],
                step: 1,

            slide: function (event, ui) {
                if (ui.values[0] == ui.values[1]) {
                return false;
                }
                updateMileage(ui.values[0], ui.values[1]);
            },
            stop: function(event, ui) {
                // Clear any previous timeouts
                clearTimeout(submitTimeout);
                // Set a new timeout to submit the form after 500 milliseconds
                submitTimeout = setTimeout(function() {
                    document.getElementById('listing_filter').submit();
                }, 500);
            }
        });
    });
</script>
