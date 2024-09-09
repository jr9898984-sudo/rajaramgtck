<div class="container mt-2">

    <select wire:model.live="selectedValue">
        <?php 
    for ($i = date('n'); $i < 13; $i++) {?>
        <option
            value="{{date('Y-m-01 00:00:00', mktime(0, 0, 0, $i, 10))}}~{{date('Y-m-t 23:59:59', mktime(0, 0, 0, $i, 10))}}">
            {{date('F, Y', mktime(0, 0, 0, $i, 10))}}
        </option>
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
if (sizeof($items) > 0)
    foreach ($items as $calender) {?>
                            <div class="col-md-6" style="margin-bottom: 10px;">
                                <h6 class="calender_h6 text-center">State : {{$key[$i]}}</h6>

                                <?php        foreach ($calender as $cal) {?>
                                <div class="show_act"  style="border:2px solid #000000">
                                    <div class="col-md-6 align-content-center calender_h6">
                                        <p style="font-size:20px;"><b>{{$cal->name_of_act}}</b>
                                        </p>
                                    </div>
                                    <div class="col-md-6" style="background:#FEFF99">
                                        <table style="color:#000">
                                            <tr>
                                                <td style="padding: 5px;border-right: 2px solid #000000"> Activity Type</td>
                                                <td style="padding: 5px;">{{$cal->activity_type}}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px;border-right: 2px solid #000000">Frequency/Periodicity</td>
                                                <td style="padding: 5px;">{{$cal->frequency}}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px;border-right: 2px solid #000000">Period</td>
                                                <td style="padding: 5px;">{{$cal->period}}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px;border-right: 2px solid #000000">Due Date</td>
                                                <td style="padding: 5px;">{{date('M j, Y',strtotime($cal->due_date))}}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 5px;border-right: 2px solid #000000">Payment Mode</td>
                                                <td style="padding: 5px;">{{$cal->payment_mode}}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    </div>
                                    <?php        }?>
                                </div>
                                <?php        $i++;
    } else {?>
                                <div class="col-md-12 justify-center" style="padding: 50px;font-size: 26px;">
                                    Sorry, No payment Pending for your Selection
                                </div>
                                <?php }
?>
                                <b>Note: The calendar contains information only on Remittances & Returns applicable to
                                    35 States, Union Territory and the Central Government</b>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>