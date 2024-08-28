<div class="container mt-5">
<div class="row">
<div class="col-md-12">
    <div class="row">
        <div class="col-md-2">
            <select id="calender_date" name="calender_date">
                <?php 
    for ($i = date('n'); $i < 13; $i++) {?>
                <option value="{{date('Y-m-01', mktime(0, 0, 0, $i, 10))}}:{{date('Y-m-t', mktime(0, 0, 0, $i, 10))}}">
                    {{date('F, Y', mktime(0, 0, 0, $i, 10))}}</option>
                <?php
} ?>
                ?>
            </select>

        </div>
        <div class="col-md-10">
            <div class="row">
                <?php $key = array_keys($calenders);
$i = 0;
foreach ($calenders as $calender) {?>
                <div class="col-md-6">
                    <h6 class="calender_h6">{{$key[$i]}}</h6>
                    <?php foreach($calender as $cal){?>
                        <span><em>Due Date*: </em>{{date('d F, Y', strtotime($cal->due_date))}}</span>
                        <br><span><em>Payment Mode: </em>{{$cal->payment_mode}}</span>
                    <p class="divider">{{$cal->name_of_act}}
                        
                    </p>
                    
                    <?php  
}?>
                </div>
                <?php    $i++;
}?>
<b>Note: The calendar contains information only on Remittances & Returns applicable to 35 States, Union Territory and the Central Government</b>
            </div>
        </div>
    </div>
</div>
</div>
</div>