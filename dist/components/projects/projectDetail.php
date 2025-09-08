<?php
// set the base apps path
set_include_path(realpath($_SERVER['DOCUMENT_ROOT']));
?>
<?php
    $detail =  ProjectDetails::projectDetailsNew($_GET['sid'])[0];
?>

<!--begin::Navbar-->
<div class="card mb-6 mb-xl-8">
    <div class="card-body pt-9 pb-0">
        <!--begin::Details-->
        <div class="d-flex flex-wrap flex-sm-nowrap mb-6">
            <!--begin::Image-->
            <div class="d-flex flex-center flex-shrink-0 bg-light rounded w-150px h-150px w-lg-150px me-7 mb-4">
                <img class="mw-100px mw-lg-150px" src="assets/media/provider/<?php echo $detail['provider_logo'] ?>.webp" alt="image" />
            </div>
            <!--end::Image-->
            <!--begin::Wrapper-->
            <div class="flex-grow-1">
                <!--begin::Head-->
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                    <!--begin::Details-->
                    <div class="d-flex flex-column">
                        <!--begin::Status-->
                        <div class="d-flex align-items-center mb-1">
                            <a href="javascript:void()" class="text-gray-800 text-hover-primary fs-2 fw-bold me-3" style="min-width: 150px;"><?php if ($detail['reference_no'] !== null) { echo $detail['reference_no']; } else { echo '-'; } ?></a>
                            <span class="badge badge-light-<?php echo $detail['status_color'] ?> me-auto"><?php echo $detail['status'] ?></span>
                        </div>
                        <!--end::Status-->
                        <!--begin::Description-->
                        <div class="d-flex">
                            <?php $dist = explode(",", $detail['districts']);
                            $colors = array('primary', 'info', 'success', 'danger', 'warning', 'dark');
                            shuffle($colors);
                            foreach ($dist as $row) {
                                echo '<span class="badge badge-light-' . array_shift($colors) . ' me-2">' . $row . '</span>';
                            }
                            ?>
                        </div>
                        <div class="d-flex"><span class="text-gray-600 fs-4"><?php echo $detail['project_title']; ?></span></div>

                        <!--end::Description-->
                    </div>
                    <!--end::Details-->
                    <!--begin::Actions-->
                    <div class="d-flex mb-4">
                        <button type="button" class="btn btn-icon btn-sm btn-bg-light btn-active-color-warning me-3"><i class="fad fa-star"></i></button>
                        <!--begin::Menu-->
                        <div class="me-0">
                            <button class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <i class="bi bi-three-dots fs-3"></i>
                            </button>
                            <!--begin::Menu 3-->
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-semibold w-200px py-3" data-kt-menu="true">
                                <!--begin::Menu item-->
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link  px-3"><i class="menu-icon fad fa-edit me-2 fs-4"></i>Kemaskini</a>
                                </div>
                                <!--end::Menu item-->
                                <!--begin::Menu item-->
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3"><i class=" menu-icon fad fa-file-chart-pie me-2 fs-4"></i>Ringkasan</a>
                                </div>
                                <!--end::Menu item-->
                            </div>
                            <!--end::Menu 3-->
                        </div>
                        <!--end::Menu-->
                    </div>
                    <!--end::Actions-->
                </div>
                <!--end::Head-->
                <!--begin::Info-->
                <div class="d-flex flex-wrap justify-content-start">
                    <!--begin::Stats-->
                    <div class="d-flex flex-wrap">
                        <!--begin::Stat-->
                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                            <!--begin::Number-->
                            <div class="d-flex align-items-center">
                                <div class="fs-4 fw-bold"><?php echo $detail['provider_name'] ?></div>
                            </div>
                            <!--end::Number-->
                            <!--begin::Label-->
                            <div class="fw-semibold fs-6 text-gray-400">Penyedia Utiliti</div>
                            <!--end::Label-->
                        </div>
                        <!--end::Stat-->
                        <!--begin::Stat-->
                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                            <!--begin::Number-->
                            <div class="d-flex align-items-center">
                                <div class="fs-4 fw-bold"><?php echo General::convertDate($detail['submit_date']) ?></div>
                            </div>
                            <!--end::Number-->
                            <!--begin::Label-->
                            <div class="fw-semibold fs-6 text-gray-400">Tarikh Permohonan</div>
                            <!--end::Label-->
                        </div>
                        <!--end::Stat-->
                        <!--begin::Stat-->
                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                            <!--begin::Number-->
                            <div class="d-flex align-items-center">
                                <div class="fs-4 fw-bold" data-kt-countup="true" data-kt-countup-value="<?php echo $detail['application_length'] ?>">0</div><span class="fs-4 fw-bold"> m</span>
                            </div>
                            <!--end::Number-->
                            <!--begin::Label-->
                            <div class="fw-semibold fs-6 text-gray-400">Jarak Permohonan</div>
                            <!--end::Label-->
                        </div>
                        <!--end::Stat-->
                        <!--begin::Stat-->
                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                            <!--begin::Number-->
                            <div class="d-flex align-items-center">
                                <div class="fs-4 fw-bold" data-kt-countup="true" data-kt-countup-value="0" data-kt-countup-prefix="RM">0</div>
                            </div>
                            <!--end::Number-->
                            <!--begin::Label-->
                            <div class="fw-semibold fs-6 text-gray-400">Wang Cagaran</div>
                            <!--end::Label-->
                        </div>
                        <!--end::Stat-->
                    </div>
                    <!--end::Stats-->
                </div>
                <!--end::Info-->
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Details-->
        <div class="separator"></div>
        <!--begin::Nav-->
        <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
            <!--begin::Nav item-->
            <li class="nav-item">
                <a class="nav-link w-100 active btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#kt_vtab_pane_1">
                    <i class="fad fa-rectangle-history-circle-user fs-1 me-2"></i>
                    <span class="d-flex flex-column align-items-start">
                        <span class="fs-4 fw-bold">Butiran</span>
                        <span class="fs-7">Permohonan</span>
                    </span>
                </a>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item">
                <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#kt_vtab_pane_2">
                    <i class="fad fa-map-location fs-1 me-2"></i>
                    <span class="d-flex flex-column align-items-start">
                        <span class="fs-4 fw-bold">Butiran</span>
                        <span class="fs-7">Pelan & GIS</span>
                    </span>
                </a>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item">
                <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#kt_vtab_pane_3">
                    <i class="fad fa-folder-open fs-1 me-2"></i>
                    <span class="d-flex flex-column align-items-start">
                        <span class="fs-4 fw-bold">Senarai</span>
                        <span class="fs-7">Lampiran</span>
                    </span>
                </a>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item">
                <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#kt_vtab_pane_4">
                    <i class="fad fa-timeline fs-1 me-2"></i>
                    <span class="d-flex flex-column align-items-start">
                        <span class="fs-4 fw-bold">Kronologi</span>
                        <span class="fs-7">Permohonan</span>
                    </span>
                </a>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item">
                <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#kt_vtab_pane_5">
                    <i class="fad fa-chart-gantt fs-1 me-2"></i>
                    <span class="d-flex flex-column align-items-start">
                        <span class="fs-4 fw-bold">Aliran</span>
                        <span class="fs-7">Kerja</span>
                    </span>
                </a>
            </li>
            <!--end::Nav item-->
        </ul>
        <!--end::Nav-->
    </div>
</div>
<!--end::Navbar-->

<!--begin::myTabContent-->
<div class="tab-content" id="myTabContent">
    <!-- begin::tab Butiran Permohonan-->
    <?php if (isset($detail['project_title'])) { ?>
        <!--begin::permohonan-->
        <div class="tab-pane fade show active" id="kt_vtab_pane_1">
            <!-- begin::tab Slider-->
            <div class="tns tns-default" style="direction: ltr">
                <!--begin::Slider-->
                <div
                    data-tns="true"
                    data-tns-loop="true"
                    data-tns-swipe-angle="false"
                    data-tns-speed="2000"
                    data-tns-autoplay="true"
                    data-tns-autoplay-timeout="18000"
                    data-tns-controls="true"
                    data-tns-nav="false"
                    data-tns-items="3"
                    data-tns-center="false"
                    data-tns-dots="false"
                    data-tns-prev-button="#kt_team_slider_prev1"
                    data-tns-next-button="#kt_team_slider_next1">

                    <?php
                        $data = explode(",", $detail['contact_id']);

                        foreach ($data as $rtrim) {
                            $ctcIdTrim = trim($rtrim, '{}'); // Remove curly braces
                            $officer = ProjectDetails::getOfficer($ctcIdTrim);

                            foreach ($officer as $row) { 
                                if($row['type'] == 1) {
                                    $typeApplicant = 'Kontraktor/Pemaju';
                                } else if($row['type'] == 2)  {
                                    $typeApplicant = 'Perunding Kejuruteraan';
                                } else if($row['type'] == 3)  {
                                    $typeApplicant = 'Penyedia Utiliti';
                                } else if($row['type'] == 4)  {
                                    $typeApplicant = 'Suruhanjaya';
                                } else {
                                    $typeApplicant = '-';
                                }
                                
                                ?>
                                <!--begin::Item Applicant-->
                                <div class="mx-5">
                                    <!--begin::other details-->
                                    <div class="card card-flush h-lg-100" id="kt_contacts_main">
                                        <!--begin::Card header-->
                                        <div class="pt-3 ms-10" id="kt_chat_contacts_header">
                                            <!--begin::Card title-->
                                            <div class="card-title">
                                                <h4>Maklumat <?php echo $typeApplicant; ?></h4>
                                            </div>
                                            <!--end::Card title-->
                                        </div>
                                        <!--end::Card header-->
                                        <div class="separator"></div>

                                        <?php if (isset($row['full_name'])) { ?>
                                        <!--begin::Card body-->
                                        <div class="card-body pt-3 pb-4">
                                            <!--begin::Profile-->
                                            <div class="d-flex gap-7 align-items-center">
                                                <!--begin::Avatar-->
                                                <div class="symbol symbol-circle symbol-40px">
                                                    <img src="<?php echo General::getProfile('blank') ?>.jpg" alt="img" />
                                                </div>
                                                <!--end::Avatar-->
                                                <!--begin::Contact details-->
                                                <div class="d-flex flex-column gap-2 mb-2">
                                                    <!--begin::Name-->
                                                    <span class="text-gray-800 fs-7 fw-bold"><?php echo $row['full_name'] ?></span>
                                                    <!--end::Name-->
                                                    <!--begin::icon-->
                                                    <div class="d-flex align-items-center gap-2">
                                                        <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                                        <span class="svg-icon svg-icon-2">
                                                            <i class="fad fa-envelope fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $row['email'] ?>" data-kt-initialized="1"></i>

                                                            <i class="fad fa-briefcase ms-2 fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $row['position'] ?>" data-kt-initialized="1"></i>

                                                            <i class="fad fa-mobile-button ms-2 fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $row['phone_no'] ?>" data-kt-initialized="1"></i>

                                                            <i class="fad fa-house ms-2 fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $row['address_1'] ?>,<?php echo $row['address_2'] ?>,<?php echo $row['postcode'] ?> <?php echo $row['city'] ?>,<?php echo $row['state'] ?>" data-kt-initialized="1"></i>
                                                        </span>
                                                        <!--end::Svg Icon-->
                                                    </div>
                                                    <!--end::icon-->
                                                </div>
                                                <!--end::Contact details-->
                                            </div>
                                            <!--end::Profile-->
                                        </div>
                                        <!--end::Card body-->
                                        <?php } else { ?>
                                            <!--begin::Card body-->
                                            <div class="card-body pt-3 pb-4">
                                                <!--begin::Empty-->
                                                <div class="text-center ">
                                                    <!--begin::Message-->
                                                    <div class="fw-semibold">
                                                        <div class="text-muted fs-7">Tiada Maklumat <?php echo $typeApplicant; ?>...</div>
                                                    </div>
                                                    <!--end::Message-->
                                                    <!--begin::Illustration-->
                                                    <div class="text-center px-5">
                                                        <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-25 h-25px" />
                                                    </div>
                                                    <!--end::Illustration-->
                                                </div>
                                                <!--end::Empty-->
                                            </div>
                                            <!--end::Card body-->
                                        <?php } ?>
                                    </div>
                                    <!--end::other details-->
                                </div>
                                <!--end::Item Applicant-->
                        <?php } ?>
                    <?php } ?>
                    

                    <!--begin::Item GIS-->
                    <div class="mx-5">
                        <!--begin::other details-->
                        <div class="card card-flush h-lg-100" id="kt_contacts_main">
                            <!--begin::Card header-->
                            <div class="pt-3 ms-10" id="kt_chat_contacts_header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h4>Maklumat Pegawai GIS</h4>
                                </div>
                                <!--end::Card title-->
                            </div>
                            <!--end::Card header-->
                            <div class="separator"></div>

                            <?php if (isset($detail['first_name'])) { ?>
                                <!--begin::Card body-->
                                <div class="card-body pt-3 pb-4">
                                    <?php if (isset($detail['first_name'])) {
                                        if ($detail['profile_pic'] == null) {
                                            $img = "blank";
                                        } else {
                                            $img = $detail['ProfilePic'];
                                        };
                                    ?>
                                        <!--begin::Profile-->
                                        <div class="d-flex gap-7 align-items-center">
                                            <!--begin::Avatar-->
                                            <div class="symbol symbol-circle symbol-40px">
                                                <img src="<?php echo General::getProfile($img) ?>.jpg" alt="img" />
                                            </div>
                                            <!--end::Avatar-->
                                            <!--begin::Contact details-->
                                            <div class="d-flex flex-column gap-2">
                                                <!--begin::Name-->
                                                <span class="text-gray-800 fs-7 fw-bold"><?php echo $detail['first_name'] ?></span>
                                                <!--end::Name-->
                                                <!--begin::icon-->
                                                <div class="d-flex align-items-center gap-2">
                                                    <!--begin::Svg Icon | path: icons/duotune/communication/com011.svg-->
                                                    <span class="svg-icon svg-icon-2">
                                                        <i class="fad fa-envelope fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $detail['email'] ?>" data-kt-initialized="1"></i>

                                                        <i class="fad fa-briefcase ms-2 fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $detail['position'] ?>" data-kt-initialized="1"></i>

                                                        <i class="fad fa-mobile-button ms-2 fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $detail['phone_no'] ?>" data-kt-initialized="1"></i>

                                                        <i class="fad fa-house ms-2 fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $detail['first_address'] ?>,<?php echo $detail['second_address'] ?>,<?php echo $detail['postcode'] ?>" data-kt-initialized="1"></i>
                                                    </span>
                                                    <!--end<i class="fad fa-envelope fs-4" data-bs-toggle="tooltip" data-bs-original-title="<?php echo $detail['email'] ?>" data-kt-initialized="1"></i> ::Svg Icon-->
                                                </div>
                                                <!--end::icon-->
                                            </div>
                                            <!--end::Contact details-->
                                        </div>
                                        <!--end::Profile-->
                                    <?php } ?>
                                </div>
                                <!--end::Card body-->
                            <?php } else { ?>
                                <!--begin::Card body-->
                                <div class="card-body pt-3 pb-4">
                                    <!--begin::Empty-->
                                    <div class="text-center ">
                                        <!--begin::Message-->
                                        <div class="fw-semibold">
                                            <div class="text-muted fs-7">Tiada Maklumat GIS...</div>
                                        </div>
                                        <!--end::Message-->
                                        <!--begin::Illustration-->
                                        <div class="text-center px-5">
                                            <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-25 h-25px" />
                                        </div>
                                        <!--end::Illustration-->
                                    </div>
                                    <!--end::Empty-->
                                </div>
                                <!--end::Card body-->
                            <?php } ?>
                        </div>
                        <!--end::other details-->
                    </div>
                    <!--end::Item GIS-->

                    <!--begin::Item Others-->
                    <div class="mx-5">
                        <!--begin::other details-->
                        <div class="card card-flush h-lg-100" id="kt_contacts_main">
                            <!--begin::Card header-->
                            <div class="pt-3 ms-10" id="kt_chat_contacts_header">
                                <!--begin::Card title-->
                                <div class="card-title">
                                    <h4>Maklumat Pegawai</h4>
                                </div>
                                <!--end::Card title-->
                            </div>
                            <!--end::Card header-->
                            <div class="separator"></div>
                            <!--begin::Card body-->
                            <div class="card-body pt-3 pb-4">
                                <!--begin::Empty-->
                                <div class="text-center ">
                                    <!--begin::Message-->
                                    <div class="fw-semibold">
                                        <div class="text-muted fs-7">Tiada Maklumat Pegawai...</div>
                                    </div>
                                    <!--end::Message-->
                                    <!--begin::Illustration-->
                                    <div class="text-center px-5">
                                        <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-25 h-25px" />
                                    </div>
                                    <!--end::Illustration-->
                                </div>
                                <!--end::Empty-->
                            </div>
                            <!--end::Card body-->
                        </div>
                        <!--end::other details-->
                    </div>
                    <!--end::Item Others-->
                </div>
                <!--end::Slider-->

                <!--begin::Slider button-->
                <button class="btn btn-icon btn-active-color-primary pb-2" id="kt_team_slider_prev1">
                    <i class="fad fa-chevron-left"></i>
                </button>
                <!--end::Slider button-->

                <!--begin::Slider button-->
                <button class="btn btn-icon btn-active-color-primary pb-2" id="kt_team_slider_next1">
                    <i class="fad fa-chevron-right"></i>
                </button>
                <!--end::Slider button-->
            </div>
            <!-- end::tab Slider-->

            <!--begin::details View if authority already exists-->
            <?php if (isset($detail['authority_id'])) { ?>
            <div class="card mb-5 mb-xl-10 mt-8">
                <!--begin::Card header-->
                <div class="card-header cursor-pointer">
                    <!--begin::Card title-->
                    <div class="card-title m-0">
                        <h3 class="fw-bold m-0">Batu Penanda</h3>
                    </div>
                    <!--end::Card title-->
                </div>
                <!--begin::Card header-->
                <!--begin::Card body-->
                <div class="card-body p-9">
                    <?php $authorities = ProjectDetails::getAuthorities($detail['system_id']); 

                    foreach ($authorities as $row) { ?>
                        <!--begin::Accordion-->
                        <div class="accordion" id="kt_accordion_1">
                            <div class="border border-gray-300 border-dashed rounded min-w-125px mb-5">
                                <div class="accordian-item" id="kt_accordion_header_<?php echo $row['authority_id'] ?> ">
                                    <button class="accordion-button fs-4 fw-semibold " type="button" data-bs-toggle="collapse" data-bs-target="#kt_accordion_body_<?php echo $row['authority_id'] ?> " aria-expanded="true" aria-controls="kt_accordion_1_body_1">
                                        <!--begin::Image-->
                                        <div class="d-flex flex-center flex-shrink-0 bg-light rounded w-60px h-60px w-lg-60px me-7 ">
                                            <img class="mw-30px mw-lg-60px" src="assets/media/authorities/<?php echo $row['logo'] ?>.png" alt="image" />
                                        </div>
                                        <!--end::Image-->
                                        <!--begin::Label-->
                                        <div class="d-flex flex-center fs-4 fw-bold"><?php echo $row['name'] ?></div>
                                        <!--end::Label-->
                                    </button>
                                </div>

                                <div id="kt_accordion_body_<?php echo $row['authority_id'] ?>" class="accordion-collapse collapse show" aria-labelledby="kt_accordion_header_<?php echo $row['authority_id'] ?>" data-bs-parent="#kt_accordion_1">
                                    <!--begin::Nav-->
                                    <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
                                        <!--begin::Nav item-->
                                        <li class="nav-item">
                                            <a class="nav-link w-100 active btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#tab_wl_<?php echo $row['authority_id'] ?> ">
                                                <i class="fad fa-road fs-1 me-2"></i>
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-7">Izin Lalu</span>
                                                </span>
                                            </a>
                                        </li>
                                        <!--end::Nav item-->

                                        <!--begin::Nav item-->
                                        <li class="nav-item">
                                            <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#tab_pk_<?php echo $row['authority_id'] ?>">
                                                <i class="fad fa-file-certificate fs-1 me-2"></i>
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-7">Permit Kerja</span>
                                                </span>
                                            </a>
                                        </li>
                                        <!--end::Nav item-->

                                        <!--begin::Nav item-->
                                        <li class="nav-item">
                                            <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#tab_notice_<?php echo $row['authority_id'] ?> ">
                                                <i class="fad fa-snowplow fs-1 me-2"></i>
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-7">Notis</span>
                                                </span>
                                            </a>
                                        </li>
                                        <!--end::Nav item-->

                                        <!--begin::Nav item-->
                                        <li class="nav-item">
                                            <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#tab_cpc_<?php echo $row['authority_id'] ?> ">
                                                <i class="fad fa-file-check fs-1 me-2"></i>
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-7">CPC</span>
                                                </span>
                                            </a>
                                        </li>
                                        <!--end::Nav item-->

                                        <!--begin::Nav item-->
                                        <li class="nav-item">
                                            <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#tab_ccc_<?php echo $row['authority_id'] ?> ">
                                                <i class="fad fa-file-contract fs-1 me-2"></i>
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-7">CCC</span>
                                                </span>
                                            </a>
                                        </li>
                                        <!--end::Nav item-->

                                        <!--begin::Nav item-->
                                        <li class="nav-item">
                                            <a class="nav-link w-100 btn btn-flex btn-active-light-primary m-3" data-bs-toggle="tab" href="#tab_dr_<?php echo $row['authority_id'] ?> ">
                                                <i class="fad fa-money-check-pen fs-1 me-2"></i>
                                                <span class="d-flex flex-column align-items-start">
                                                    <span class="fs-7">Pemulangan Wang Cagaran</span>
                                                </span>
                                            </a>
                                        </li>
                                        <!--end::Nav item-->

                                    </ul>
                                    <!--end::Nav-->

                                    <!--begin::accordion-body-->
                                    <div class="accordion-body">
                                        <!--begin::tab View-->
                                        <div class="tab-content" id="myTabContent">
                                            <!--begin::tab View wayleave-->
                                            <div class="tab-pane fade show active me-0" id="tab_wl_<?php echo $row['authority_id'] ?>">
                                                <?php if ($row['approval_date'] !== null) { ?>
                                                    <!-- <div class="container mb-10"> -->
                                                    <div class="col-md-12 mb-10">
                                                        <div style="display:inline-block;width:100%;overflow-y:auto;">
                                                            <ul class="timeline timeline-horizontal">
                                                                <!--begin::Start-->
                                                                <li class="timeline-item"><div class="timeline-badge-start-end bg-primary border-2 border-primary"></div></li>
                                                                <!--end::Start-->

                                                                <!--begin::Col LTA-->
                                                                <?php if ($row['approval_date'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Lawatan Tapak</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Jemputan :</span>
                                                                                                    <?php 
                                                                                                        if ($row['approval_date'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['approval_date']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Laporan :</span>
                                                                                                    <?php 
                                                                                                        if ($row['approval_date'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['approval_date']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col LTA-->

                                                                <!--begin::Col PKIL-->
                                                                <?php if ($row['dt_auth_ltr_created'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Permohonan Kelulusan Izin Lalu</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_auth_ltr_created'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_auth_ltr_created']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Hantar :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_auth_ltr_send'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_auth_ltr_send']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col PKIL-->

                                                                <!--begin::Col KIL-->
                                                                <?php if ($row['dt_appv_ltr'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Kelulusan Izin Lalu</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_appv_ltr'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_appv_ltr']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Terima :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_appv_ltr_received'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_appv_ltr_received']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col KIL-->

                                                                <!--begin::Col MKIL-->
                                                                <?php if ($row['dt_fb_ltr_created'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Maklum Balas Kelulusan Izin Lalu</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_fb_ltr_created'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_fb_ltr_created']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Hantar :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_fb_ltr_send'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_fb_ltr_send']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col MKIL-->

                                                                <!--begin::End-->
                                                                <?php if($row['dt_fb_ltr_send'] != null) { ?>
                                                                <li class="timeline-item"><div class="timeline-badge-start-end bg-primary border-2 border-primary"></div></li>
                                                                <?php } ?>
                                                                <!--begin::End-->

                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <!-- </div> -->

                                                <?php } else { ?>
                                                    <!--begin::Row-->
                                                    <div class="row g-6 g-xl-9 mb-6 mb-xl-9 text-center">
                                                        <!--begin::Empty-->
                                                        <div data-kt-search-element="empty" class="text-center">
                                                            <!--begin::Message-->
                                                            <div class="fw-semibold py-10">
                                                                <div class="text-gray-600 fs-3 mb-2">Tiada Milestone</div>
                                                                <div class="text-muted fs-6">Permohonan Izin Lalu...</div>
                                                            </div>
                                                            <!--end::Message-->
                                                            <!--begin::Illustration-->
                                                            <div class="text-center px-5">
                                                                <img src="assets/media/illustrations/empty/Content.svg" alt="" class="w-100 h-200px" />
                                                            </div>
                                                            <!--end::Illustration-->
                                                        </div>
                                                        <!--end::Empty-->
                                                    </div>
                                                    <!--end:Row-->
                                                <?php } ?>
                                            </div>
                                            <!--end::tab View wayleave-->

                                            <!--begin::tab View permit kerja-->
                                            <div class="tab-pane fade" id="tab_pk_<?php echo $row['authority_id'] ?>">
                                                <!--begin::Row-->
                                                <div class="row g-6 mb-6 g-xl-9 mb-xl-9">
                                                    <!--begin::Col BKPK-->
                                                    <div class="col-md-6 col-xxl-4">
                                                        <!--begin::Card-->
                                                        <div class="card ">
                                                            <!--begin::Card body-->
                                                            <div class="card-body d-flex flex-center flex-column py-9 px-5">
                                                                <!--begin::Name-->
                                                                <div class="fs-4 text-gray-800 fw-bold mb-5">Serahan BKPK Dari Pemohon</div>
                                                                <!--end::Name-->

                                                                <!--begin::Info-->
                                                                <div class="d-flex flex-center flex-wrap mb-0">
                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-info">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Terima</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_wpal_submitted'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_wpal_submitted']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->

                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-success">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Semakan Oleh RO</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_wpal_checked'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_wpal_checked']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->
                                                                </div>
                                                                <!--end::Info-->
                                                            </div>
                                                            <!--begin::Card body-->
                                                        </div>
                                                        <!--begin::Card-->
                                                    </div>
                                                    <!--end::Col BKPK-->

                                                    <!--begin::Col Permohonan Permit Kerja-->
                                                    <div class="col-md-6 col-xxl-4">
                                                        <!--begin::Card-->
                                                        <div class="card ">
                                                            <!--begin::Card body-->
                                                            <div class="card-body d-flex flex-center flex-column py-9 px-5">
                                                                <!--begin::Name-->
                                                                <div class="fs-4 text-gray-800 fw-bold mb-5">Surat Permohonan Permit Kerja</div>
                                                                <!--end::Name-->

                                                                <!--begin::Info-->
                                                                <div class="d-flex flex-center flex-wrap mb-0">
                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-info">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Surat</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_auth_ltr_created'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_auth_ltr_created']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->

                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-success">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Surat Permohonan Dihantar</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_auth_ltr_send'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_auth_ltr_send']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->
                                                                </div>
                                                                <!--end::Info-->
                                                            </div>
                                                            <!--begin::Card body-->
                                                        </div>
                                                        <!--begin::Card-->
                                                    </div>
                                                    <!--end::Col Permohonan Permit Kerja-->

                                                    <!--begin::Col Kelulusan Permit Kerja-->
                                                    <div class="col-md-6 col-xxl-4">
                                                        <!--begin::Card-->
                                                        <div class="card ">
                                                            <!--begin::Card body-->
                                                            <div class="card-body d-flex flex-center flex-column py-9 px-5">
                                                                <!--begin::Name-->
                                                                <div class="fs-4 text-gray-800 fw-bold mb-5">Surat Kelulusan Permit Kerja</div>
                                                                <!--end::Name-->

                                                                <!--begin::Info-->
                                                                <div class="d-flex flex-center flex-wrap mb-0">
                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-info">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Kelulusan</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_appv_ltr_created'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_appv_ltr_created']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->

                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-success">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Terima Surat Kelulusan</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_appv_received'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_appv_received']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->
                                                                </div>
                                                                <!--end::Info-->
                                                            </div>
                                                            <!--begin::Card body-->
                                                        </div>
                                                        <!--begin::Card-->
                                                    </div>
                                                    <!--end::Col Kelulusan Permit Kerja-->

                                                    <!--begin::Col Perakuan Permit Kerja-->
                                                    <div class="col-md-6 col-xxl-4">
                                                        <!--begin::Card-->
                                                        <div class="card ">
                                                            <!--begin::Card body-->
                                                            <div class="card-body d-flex flex-center flex-column py-9 px-5">
                                                                <!--begin::Name-->
                                                                <div class="fs-4 text-gray-800 fw-bold mb-5">Perakuan Permit Kerja</div>
                                                                <!--end::Name-->

                                                                <!--begin::Info-->
                                                                <div class="d-flex flex-center flex-wrap mb-0">
                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-info">
                                                                        <div class="fs-6 fw-bold text-gray-700">No Perakuan</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['no_wp_recog'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. $row['no_wp_recog'];
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->

                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-success">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Makluman</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_wp_recog_notify'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_wp_recog_notify']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->
                                                                </div>
                                                                <!--end::Info-->
                                                            </div>
                                                            <!--begin::Card body-->
                                                        </div>
                                                        <!--begin::Card-->
                                                    </div>
                                                    <!--end::Col Perakuan Permit Kerja-->

                                                    <!--begin::Col Serahan Perakuan Permit Kerja-->
                                                    <div class="col-md-6 col-xxl-4">
                                                        <!--begin::Card-->
                                                        <div class="card ">
                                                            <!--begin::Card body-->
                                                            <div class="card-body d-flex flex-center flex-column py-9 px-5">
                                                                <!--begin::Name-->
                                                                <div class="fs-4 text-gray-800 fw-bold mb-5">Serahan Perakuan Permit Kerja</div>
                                                                <!--end::Name-->

                                                                <!--begin::Info-->
                                                                <div class="d-flex flex-center flex-wrap mb-0">
                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-success">
                                                                        <div class="fs-6 fw-bold text-gray-700">Tarikh Serahan</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['dt_wp_recog_submit'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. General::convertDate($row['dt_wp_recog_submit']);
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->

                                                                    <!--begin::Stats-->
                                                                    <div class="border border-dashed rounded w-300px py-3 px-4 mx-2 mb-3 bg-light-info">
                                                                        <div class="fs-6 fw-bold text-gray-700">Nama Penerima</div>
                                                                        <div class="fw-semibold text-gray-400">
                                                                            <?php 
                                                                                if ($row['wp_recog_received_by'] !== null) {
                                                                                    echo '<i class="fad fa-calendar-days fs-3 me-2"></i>'. $row['wp_recog_received_by'];
                                                                                } else {
                                                                                    echo '-';
                                                                                } 
                                                                            ?>
                                                                        </div>
                                                                    </div>
                                                                    <!--end::Stats-->
                                                                </div>
                                                                <!--end::Info-->
                                                            </div>
                                                            <!--begin::Card body-->
                                                        </div>
                                                        <!--begin::Card-->
                                                    </div>
                                                    <!--end::Col Serahan Perakuan Permit Kerja-->

                                                </div>
                                                <!--end::Row-->
                                            </div>
                                            <!--end::tab View permit kerja-->

                                            <!--begin::tab View Notice-->
                                            <div class="tab-pane fade" id="tab_notice_<?php echo $row['authority_id'] ?>">
                                                <?php if ($row['dt_ws_ltr_created'] !== null) { ?>
                                                    <!-- <div class="container mb-10"> -->
                                                    <div class="col-md-12 mb-10">
                                                        <div style="display:inline-block;width:100%;overflow-y:auto;">
                                                            <ul class="timeline timeline-horizontal">
                                                                <!--begin::Start-->
                                                                <li class="timeline-item"><div class="timeline-badge-start-end bg-primary border-2 border-primary"></div></li>
                                                                <!--end::Start-->

                                                                <!--begin::Col Notis Nula Kerja-->
                                                                <?php if ($row['dt_ws_ltr_created'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Notis Mula Kerja</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_ws_ltr_created'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_ws_ltr_created']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Terima :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_ws_ltr_received'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_ws_ltr_received']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col Notis Mula Kerja-->

                                                                <!--begin::Col Tarikh Pengorekan-->
                                                                <?php if ($row['dt_ws'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Tarikh Pengorekan</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">  
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Mula :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_ws'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_ws']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">    
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Akhir :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_wf'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_wf']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col Tarikh Pengorekan-->

                                                                <!--begin::Col Notis Siap Kerja-->
                                                                <?php if ($row['dt_wf_ltr_created'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Notis Siap Kerja</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_wf_ltr_created'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_wf_ltr_created']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Terima :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_wf_ltr_received'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_wf_ltr_received']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col Notis Siap Kerja-->

                                                                <!--begin::End-->
                                                                <?php if($row['dt_wf_ltr_received'] != null) { ?>
                                                                <li class="timeline-item"><div class="timeline-badge-start-end bg-primary border-2 border-primary"></div></li>
                                                                <?php } ?>
                                                                <!--begin::End-->

                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <!-- </div> -->

                                                <?php } else { ?>
                                                    <!--begin::Row-->
                                                    <div class="row g-6 g-xl-9 mb-6 mb-xl-9 text-center">
                                                        <!--begin::Empty-->
                                                        <div data-kt-search-element="empty" class="text-center">
                                                            <!--begin::Message-->
                                                            <div class="fw-semibold py-10">
                                                                <div class="text-gray-600 fs-3 mb-2">Tiada Milestone</div>
                                                                <div class="text-muted fs-6">Notis Kerja...</div>
                                                            </div>
                                                            <!--end::Message-->
                                                            <!--begin::Illustration-->
                                                            <div class="text-center px-5">
                                                                <img src="assets/media/illustrations/empty/Content.svg" alt="" class="w-100 h-200px" />
                                                            </div>
                                                            <!--end::Illustration-->
                                                        </div>
                                                        <!--end::Empty-->
                                                    </div>
                                                    <!--end:Row-->
                                                <?php } ?>
                                            </div>
                                            <!--end::tab View Notice-->

                                            <!--begin::tab View CPC-->
                                            <div class="tab-pane fade" id="tab_cpc_<?php echo $row['authority_id'] ?>">
                                                <?php if ($row['dt_wf_ltr_created'] !== null) { ?>
                                                    <!-- <div class="container mb-10"> -->
                                                    <div class="col-md-12 mb-10">
                                                        <div style="display:inline-block;width:100%;overflow-y:auto;">
                                                            <ul class="timeline timeline-horizontal">
                                                                <!--begin::Start-->
                                                                <li class="timeline-item"><div class="timeline-badge-start-end bg-primary border-2 border-primary"></div></li>
                                                                <!--end::Start-->

                                                                <!--begin::Col Notis Siap Kerja-->
                                                                <?php if ($row['dt_wf_ltr_created'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Notis Siap Kerja</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_wf_ltr_created'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_wf_ltr_created']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Terima :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_wf_ltr_received'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_wf_ltr_received']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col Notis Siap Kerja-->

                                                                <!--begin::Col PCPC-->
                                                                <?php if ($row['dt_auth_ltr_created'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Permohonan Siap Kerja</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_auth_ltr_created'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_auth_ltr_created']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Hantar :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_auth_ltr_send'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_auth_ltr_send']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col PCPC-->

                                                                <!--begin::Col KIL-->
                                                                <?php if ($row['dt_appv_ltr'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Kelulusan Izin Lalu</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_appv_ltr'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_appv_ltr']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Terima :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_appv_ltr_received'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_appv_ltr_received']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col KIL-->

                                                                <!--begin::Col MKIL-->
                                                                <?php if ($row['dt_fb_ltr_created'] !== null) { ?>
                                                                    <li class="timeline-item">
                                                                        <div class="timeline-badge bg-white border border-2 border-primary"></div>
                                                                        <div class="timeline-panel border border-primary rounded-3">
                                                                            <div class="timeline-heading">
                                                                                <h5 class="timeline-title">Maklum Balas Kelulusan Izin Lalu</h5>
                                                                            </div>
                                                                            <div class="separator mb-3"></div>
                                                                            <div class="timeline-body">
                                                                                <!--begin::Col-->  
                                                                                <div class="col-sm-12">
                                                                                    <!--begin::Wrapper-->  
                                                                                    <div class="d-flex flex-column h-100">
                                                                                        <!--begin::Items-->   
                                                                                        <div class="d-flex align-items-center flex-wrap d-grid gap-2">
                                                                                            <!--begin::Item-->                  
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Surat :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_fb_ltr_created'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_fb_ltr_created']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                    
                                                                                            <!--end::Item-->  

                                                                                            <!--begin::Item-->                    
                                                                                            <div class="d-flex align-items-center">
                                                                                                <!--begin::Info-->
                                                                                                <div class="m-0">                            
                                                                                                    <span class="fw-semibold text-gray-500 d-block fs-8">Tarikh Hantar :</span>
                                                                                                    <?php 
                                                                                                        if ($row['dt_fb_ltr_send'] !== null) {
                                                                                                            echo '<span class="fw-bold text-gray-800 fs-7">'. General::convertDate($row['dt_fb_ltr_send']) .'</span>';
                                                                                                        } else {
                                                                                                            echo '-';
                                                                                                        } 
                                                                                                    ?>
                                                                                                </div>
                                                                                                <!--end::Info-->
                                                                                            </div>                      
                                                                                            <!--end::Item-->  
                                                                                        </div>
                                                                                        <!--end::Items-->   
                                                                                    </div>
                                                                                    <!--end::Wrapper-->  
                                                                                </div>
                                                                                <!--end::Col-->  
                                                                            </div>
                                                                        </div>
                                                                    </li>
                                                                <?php } ?>
                                                                <!--end::Col MKIL-->

                                                                <!--begin::End-->
                                                                <?php if($row['dt_fb_ltr_send'] != null) { ?>
                                                                <li class="timeline-item"><div class="timeline-badge-start-end bg-primary border-2 border-primary"></div></li>
                                                                <?php } ?>
                                                                <!--begin::End-->

                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <!-- </div> -->

                                                <?php } else { ?>
                                                    <!--begin::Row-->
                                                    <div class="row g-6 g-xl-9 mb-6 mb-xl-9 text-center">
                                                        <!--begin::Empty-->
                                                        <div data-kt-search-element="empty" class="text-center">
                                                            <!--begin::Message-->
                                                            <div class="fw-semibold py-10">
                                                                <div class="text-gray-600 fs-3 mb-2">Tiada Milestone</div>
                                                                <div class="text-muted fs-6">Sijil Siap Kerja (CPC)...</div>
                                                            </div>
                                                            <!--end::Message-->
                                                            <!--begin::Illustration-->
                                                            <div class="text-center px-5">
                                                                <img src="assets/media/illustrations/empty/Content.svg" alt="" class="w-100 h-200px" />
                                                            </div>
                                                            <!--end::Illustration-->
                                                        </div>
                                                        <!--end::Empty-->
                                                    </div>
                                                    <!--end:Row-->
                                                <?php } ?>
                                            </div>
                                            <!--end::tab View CPC-->

                                            <!--begin::tab View CCC-->
                                            <div class="tab-pane fade" id="tab_ccc_<?php echo $row['authority_id'] ?>">
                                                <!--begin::Card body-->
                                                <div class="card-body p-9">
                                                test CCC
                                                </div>
                                                <!--end::Card body-->
                                            </div>
                                            <!--end::tab View CCC-->

                                            <!--begin::tab View deposit return-->
                                            <div class="tab-pane fade" id="tab_dr_<?php echo $row['authority_id'] ?>">
                                                <!--begin::Card body-->
                                                <div class="card-body p-9">
                                                test deposit return
                                                </div>
                                                <!--end::Card body-->
                                            </div>
                                            <!--end::tab View deposit return-->

                                        </div>
                                        <!--end::tab View-->
                                    </div>
                                    <!--end::accordion-body-->
                                </div>
                            

                            </div>
                        </div>
                        <!--end::Accordion-->
                    <?php } ?>
                </div>
                <!--end::Card body-->
            </div>
            <?php } ?>
            <!--end::details View-->

        </div>
        <!--end::permohonan-->

    <?php } else { ?>
        <!--begin::permohonan-->
        <div class="tab-pane fade card mb-5 mb-xl-10 text-center show active" id="kt_vtab_pane_1">
            <!--begin::Empty-->
            <div data-kt-search-element="empty" class="text-center">
                <!--begin::Message-->
                <div class="fw-semibold py-10">
                    <div class="text-gray-600 fs-3 mb-2">Tiada Data Bagi Butiran Permohonan</div>
                    <div class="text-muted fs-6">Sila isi butiran ini untuk paparkan data...</div>
                </div>
                <!--end::Message-->
                <!--begin::Illustration-->
                <div class="text-center px-5">
                    <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-100 h-200px" />
                </div>
                <!--end::Illustration-->
            </div>
            <!--end::Empty-->
        </div>
        <!--end::permohonan-->
    <?php } ?>
    <!--end::tab Butiran Permohonan -->

    <!--begin::tab Butiran Pelan & GIS-->
    <div class="tab-pane fade card mb-5 mb-xl-10" id="kt_vtab_pane_2">
        <!--begin::Card header-->
        <div class="card-header cursor-pointer">
            <!--begin::Card title-->
            <div class="card-title m-0">
                <h3 class="fw-bold m-0">Butiran Pelan & GIS</h3>
            </div>
            <!--end::Card title-->
        </div>
        <!--begin::Card header-->

        <!--begin::Title-->
        <div class="d-flex justify-content-between align-items-start flex-wrap m-0">
            <!--begin::User-->
            <div class="d-flex flex-column">
            </div>
            <!--end::User-->
            <!--begin::Actions-->
            <div class="d-flex p-9">
                <a href="#" class="btn btn-sm btn-light-primary me-2">Peta Permohonan</a>
                <a href="#" class="btn btn-sm btn-light-primary me-2 disabled">Peta Laluan Utiliti</a>
            </div>
            <!--end::Actions-->
        </div>
        <!--end::Title-->

        <!--begin::Card body-->
        <div class="card-body p-9">
            <div class="card-body pt-5 card-rounded" id="gpkg-map"></div>
        </div>
        <!--end::Card body-->
    </div>
    <!--end::tab Butiran Pelan & GIS-->

    <!--begin::tab Lampiran-->
    <div class="tab-pane fade" id="kt_vtab_pane_3">
        <!--begin::Card body-->
        <div class="card-body">
            <?php include "components/partials/widgets/file-managers.php" ?>
        </div>
        <!--end::Card body-->
    </div>
    <!--end::tab Lampiran-->

    <?php
    $cronology = ProjectDetails::getCronologies($detail['system_id'], null);
    $authorityData = ProjectDetails::getAuthorityData($detail['system_id']); ?>

    <!--begin::tab Kronologi-->
    <?php if (count($cronology) > 0) { ?>
        <!--begin::Kronologi-->
        <div class="tab-pane fade card mb-5 mb-xl-10" id="kt_vtab_pane_4">
            <!--begin::Card header-->
            <div class="card-header cursor-pointer">
                <!--begin::Card title-->
                <div class="card-title m-0">
                    <h3 class="fw-bold m-0">Kronologi Permohonan</h3>
                </div>
                <!--end::Card title-->
            </div>
            <!--begin::Card header-->
            <!--begin::Card body-->
            <div class="card-body p-9">
                <!--begin::Timeline-->
                <?php include "components/partials/widgets/cronology-application.php" ?>
                <!--end::Timeline-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Kronologi-->
    <?php } else { ?>
        <!--begin::Kronologi-->
        <div class="tab-pane fade card mb-5 mb-xl-10 text-center" id="kt_vtab_pane_4">
            <!--begin::Empty-->
            <div data-kt-search-element="empty" class="text-center">
                <!--begin::Message-->
                <div class="fw-semibold py-10">
                    <div class="text-gray-600 fs-3 mb-2">Tiada Data Bagi Kronologi Permohonan</div>
                </div>
                <!--end::Message-->
                <!--begin::Illustration-->
                <div class="text-center px-5">
                    <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-100 h-200px" />
                </div>
                <!--end::Illustration-->
            </div>
            <!--end::Empty-->
        </div>
        <!--end::Kronologi-->
    <?php } ?>
    <!--end::tab Kronologi-->

    <!--begin::Aliran Kerja-->
    <div class="tab-pane fade card mb-5 mb-xl-10" id="kt_vtab_pane_5">
        <!--begin::Card header-->
        <div class="card-header cursor-pointer">
            <!--begin::Card title-->
            <div class="card-title m-0">
                <h3 class="fw-bold m-0">Aliran Kerja</h3>
            </div>
            <!--end::Card title-->
        </div>
        <!--begin::Card header-->
        <!--begin::Card body-->
        <div class="card-body p-9">
            <!--begin::Timeline-->
            <?php include "components/partials/widgets/aliran-kerja.php" ?>
            <!--end::Timeline-->
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Aliran Kerja-->

</div>
<!--end::myTabContent-->