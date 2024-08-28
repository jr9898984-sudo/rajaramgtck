<div class="col-12">
   <div class="col-2">
   <select id="calender_date" name="calender_date">
    <?php 
    for($i=date('n');$i<13;$i++)
    {?>
    <option value="{{date('Y-m-01',mktime(0, 0, 0, $i, 10))}}:{{date('Y-m-t',mktime(0, 0, 0, $i, 10))}}">{{date('F, Y',mktime(0, 0, 0, $i, 10))}}</option>
    <?php
    } ?>
    ?>
   </select>
   <?php print_r($calender)?>
   </div> 
</div>