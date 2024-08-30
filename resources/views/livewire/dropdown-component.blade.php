<div class="container mt-2">

    <select wire:model.live="selectedValue">
    <?php 
    for ($i = date('n'); $i < 13; $i++) {?>
                <option value="{{date('Y-m-01 00:00:00', mktime(0, 0, 0, $i, 10))}}~{{date('Y-m-t 23:59:59', mktime(0, 0, 0, $i, 10))}}">
                    {{date('F, Y', mktime(0, 0, 0, $i, 10))}}</option>
                <?php
} ?>
                ?>
    </select>
    <select wire:model.live="type">
        <option value="">[PCS,ECS]</option>
        <option value="PCS">PCS</option>
        <option value="ECS">ECS</option>
    </select>

    

<div class="container mt-5">
       
<div class="row">
<div class="col-md-12">
    <div class="row">

        <div class="col-md-12">
            <div class="row">
                <?php $key = array_keys($items);
$i = 0;
if(sizeof($items)>0)
foreach ($items as $calender) {?>
                <div class="col-md-6">
                    <h6 class="calender_h6">{{$key[$i]}}</h6>
                    
                    <?php foreach($calender as $cal){?>
                        <p style="font-size:20px;color:crimson"><b>{{$cal->name_of_act}}</b>
                    </p>
                    <div>
                        <span><em style="background:#7F8000;color:#ffffff">Activity Type: </em>&nbsp;&nbsp;{{$cal->type}} Filing</span>
                        <br><span><em style="background:#7F8000;color:#ffffff">Frequency/Periodicity: </em>&nbsp;&nbsp;{{$cal->frequency}}</span>
                        <br><span><em style="background:#007F81;color:#ffffff">Period: </em>&nbsp;&nbsp;{{$cal->period}}</span>
                        <br/>
                    <span><em style="background:red;color:#ffffff">Due Date: </em>&nbsp;&nbsp;{{date('d F, Y', strtotime($cal->due_date))}}</span>
                    <br><span class="divider"><em style="background:#057D00;color:#ffffff">Payment Mode: </em><em>&nbsp;&nbsp;{{$cal->payment_mode}}</em></span>
                    </div>
                        
                    
                    
                    <?php  
}?>
                </div>
                <?php    $i++;
}
else{?>
   <div class="col-md-12 justify-center" style="padding: 50px;font-size: 26px;">
    Sorry, No payment Pending for your Selection
   </div> 
<?php }
?>
<b>Note: The calendar contains information only on Remittances & Returns applicable to 35 States, Union Territory and the Central Government</b>
            </div>
        </div>
    </div>
</div>
</div>
</div>
</div>


