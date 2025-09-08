
<!--begin::Row-->
<div class="row mb-6 g-5 g-xl-10"> 
    <!--begin::Col-->
    <div class="col-xl-4">
        <!--begin::Row-->
        <div class="row g-6">
            <?php $dashboard->smallTaskOverview() ?>
        </div>
        <!--end::Row-->
    </div>
    <!--end::Col-->
    <!--begin::Col-->
    <div class="col-xl-4">
        <?php $dashboard->smallMapData() ?>
    </div>
    <!--end::Col-->
    <!--begin::Col-->
    <div class="col-xl-4">
        <!--begin::Chart Overview-->
        <?php $dashboard->distanceOverview() ?>
        <!--end::Chart Overview-->
    </div>
    <!--end::Col-->
</div>
<!--end::Row-->

<!--begin::Row-->
<div class="row g-5 g-xl-10">
    <!--begin::Col-->
    <div class="col-xxl-8">
        <!--end::Row-->
        <!--begin::Gauge Chart-->
        <?php $dashboard->tableList()?>
        <!--end::Gauge Chart-->
    </div>
    <!--end::Col-->
    <!--begin::Col-->
    <div class="col-xl-4">
        <?php $dashboard->staffAttendance() ?>
    </div>
    <!--end::Col-->
</div>
<!--end::Row-->

