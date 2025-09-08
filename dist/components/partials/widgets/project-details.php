<?php
$details = new Details();
$systemId = $_GET['id'] ?? NULL; 
$roleId = $_SESSION['roleId'];
?>

<!--begin::Card-->
<div class="card mb-6 mb-xl-8">
    <!--begin::Card Body-->
    <div class="card-body pt-9 pb-0">
        <?php $provider = General::getProvider($data->provider_id); ?>

        <!--begin::Details-->
        <div class="d-flex flex-wrap flex-sm-nowrap mb-6">
            <!--begin::Image-->
            <div class="d-flex flex-center flex-shrink-0 bg-light rounded w-150px h-150px w-lg-150px me-7 mb-4">
                <img class="mw-100px mw-lg-150px" src="<?php echo $provider->logo ?>" alt="<?php echo $provider->name ?>" />
            </div>
            <!--end::Image-->

            <div class="flex-grow-1">
                <!--begin::Head-->
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                    <!--begin::Details-->
                    <div class="d-flex flex-column">
                        <!--begin::Status-->
                        <div class="d-flex align-items-center ms-n2 me-2 mb-1">
                            <a href="#" class="text-gray-800 text-hover-primary fs-2 fw-bold me-3"><?php echo $data->reference_no ?></a>
                            <?php if(isset($data->status)) {
                                $status = $data->status;
                                $status_color = $data->status_color;

                            } else{
                                $status = '-';
                                $status_color = '-';
                            } ?>
                            <span class="badge badge-light-<?php echo $status_color ?> me-auto"><?php echo $status ?></span>
                            
                        </div>
                        <!--end::Status-->
                        <!--start::District-->
                        <div class="d-flex align-items-center mb-1">
                            <?php $dist = explode(",", $data->districts);
                            $colors = array('primary', 'info', 'success', 'danger', 'warning', 'dark');
                            shuffle($colors);
                            foreach ($dist as $row) {
                                echo '<span class="badge badge-light-' . array_shift($colors) . ' me-2">' . $row . '</span>';
                            }
                            ?>
                        </div>
                        <!--end::District-->
                        <!--begin::Description-->
                        <div class="d-flex flex-wrap fw-semibold mb-4 fs-5 text-gray-400"><?php echo $data->project_title ?></div>
                        <!--end::Description-->
                    </div>
                    <!--end::Details-->
                    <!--begin::Actions-->
                    <div class="d-flex my-4">
                        <?php if($roleId == 2 || $roleId == 4 || $roleId == 5 || $roleId == 6 || $roleId == 7 || $roleId == 8 || $roleId == 9 || $roleId == 10 || $roleId == 11 || $roleId == 14 || $roleId == 18 || $roleId == 19 || $roleId == 20 || $roleId == 24 || $roleId == 26 || $roleId == 28 || $roleId == 31 || $roleId == 32) { ?>
                            <!--begin::Jump Step-->
                            <div class="d-flex me-3">
                                <button type="button" class="btn btn-flex flex-center btn-light-primary w-40px w-md-auto h-40px px-0 px-md-6"
                                data-bs-toggle="modal" data-bs-target="#modal_jump_step">
                                <i class="fad fa-archive fs-4"></i>
                                    <span class="d-none d-md-inline">Langkau</span>
                                </button>
                            </div>
                            <!--end::Jump Step-->
                        <?php } ?>

                        <!--begin::Create app-->
                        <div class="d-flex me-3">
                            <button type="button" class="btn btn-flex flex-center btn-secondary w-40px w-md-auto h-40px px-0 px-md-6"
                            data-bs-toggle="modal" data-bs-target="#modal_cancel_app">
                            <i class="fad fa-archive fs-4"></i>
                                <span class="d-none d-md-inline">Batal</span>
                            </button>
                        </div>
                        <!--end::Create app-->

                        <button type="submit" href="#" class="btn btn-sm btn-primary" 
                            onclick="window.open(`/projects/prints/BKIL/<?php echo $systemId ?>`, '_blank')" data-kt-scrolltop="true">
                            <span class="svg-icon svg-icon-3">
                                <i class="fad fa-file fs-2 me-1"></i>
                            </span>
                            <span class="indicator-label">Lihat BKIL</span>
                            <span class="indicator-progress">Sila Tunggu...
                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span>
                            </span>
                        </button>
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
                                <div class="fs-4 fw-bold"><?php echo !empty($provider->name) ? $provider->name : '-'; ?></div>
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
                                <div class="fs-4 fw-bold"><?php echo !empty($data->application_date) ? (new DateTime($data->application_date))->format('d M Y') : '-'; ?></div>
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
                                <div class="fs-4 fw-bold"><?php echo !empty($data->application_length) ? $data->application_length : '-'; ?></div>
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
                                <div class="fs-4 fw-bold"><?php echo !empty($data->sitevisit_length) ? $data->sitevisit_length : '-'; ?></div>
                            </div>
                            <!--end::Number-->
                            <!--begin::Label-->
                            <div class="fw-semibold fs-6 text-gray-400">Jarak Site Visit</div>
                            <!--end::Label-->
                        </div>
                        <!--end::Stat-->
                        <!--begin::Stat-->
                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                            <!--begin::Number-->
                            <div class="d-flex align-items-center">
                                <div class="fs-4 fw-bold"><?php echo !empty($data->sitevisit_length) ? $data->sitevisit_length : '-'; ?></div>
                            </div>
                            <!--end::Number-->
                            <!--begin::Label-->
                            <div class="fw-semibold fs-6 text-gray-400">Jarak Akhir</div>
                            <!--end::Label-->
                        </div>
                        <!--end::Stat-->
                        <!--begin::Stat-->
                        <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                            <!--begin::Number-->
                            <div class="d-flex align-items-center">
                                <div class="fs-4 fw-bold">RM - </div>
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
        </div>
        <!--end::Details-->

        <div class="separator"></div>

        <!--begin::Nav-->
        <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bold">
            <!--begin::Nav item-->
            <li class="nav-item me-6">
                <div class="d-flex flex-wrap">
                    <div class="d-flex align-items-center">
                        <i class="fad fa-rectangle-history-circle-user fs-1 me-2"></i>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="nav-link text-active-primary py-5 me-6 active" data-bs-toggle="tab" href="#tab_1">Butiran Permohonan</a>
                    </div>
                </div>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item me-6" hidden>
                <!-- FIXME - temporarily hidden for until details of Geospatial ready -->
                <div class="d-flex flex-wrap">
                    <div class="d-flex align-items-center">
                        <i class="fad fa-map-location fs-1 me-2"></i>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="nav-link text-active-primary py-5 me-6" disabled data-bs-toggle="tab" href="#tab_2">Butiran Pelan & GIS</a>
                    </div>
                </div>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item me-6">
                <div class="d-flex flex-wrap">
                    <div class="d-flex align-items-center">
                        <i class="fad fa-folder-open fs-1 me-2"></i>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="nav-link text-active-primary py-5 me-6" data-bs-toggle="tab" href="#tab_3">Senarai Lampiran</a>
                    </div>
                </div>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item me-6">
                <div class="d-flex flex-wrap">
                    <div class="d-flex align-items-center">
                        <i class="fad fa-timeline fs-1 me-2"></i>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="nav-link text-active-primary py-5 me-6" data-bs-toggle="tab" href="#tab_4">Kronologi Permohonan</a>
                    </div>
                </div>
            </li>
            <!--end::Nav item-->
            <!--begin::Nav item-->
            <li class="nav-item me-6">
                <div class="d-flex flex-wrap">
                    <div class="d-flex align-items-center">
                        <i class="fad fa-chart-gantt fs-1 me-2"></i>
                    </div>
                    <div class="d-flex align-items-center">
                        <a class="nav-link text-active-primary py-5 me-6" data-bs-toggle="tab" href="#tab_5">Aliran Kerja</a>
                    </div>
                </div>
            </li>
            <!--end::Nav item-->
        </ul>
        <!--end::Nav--> 
    </div>
    <!--end::Card Body-->
</div>
<!--end::Card-->

<!--begin::Tab Content-->
<div class="tab-content" id="myTabContent">
    <!-- begin::tab Butiran Permohonan-->
    <div class="tab-pane fade show active" id="tab_1">
        <?php 
        if (isset($data->system_id)) {
            $details->applications($systemId); 
        } else { ?>
            <div data-kt-search-element="empty" class="text-center card">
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
        <?php } ?>
    </div>
    <!-- end::tab Butiran Permohonan-->

    <!-- begin::tab Butiran Pelan & GIS-->
    <div class="tab-pane fade" id="tab_2">
        <?php $details->maps($systemId); ?>
    </div>
    <!-- end::tab Butiran Butiran Pelan & GIS-->

    <!-- begin::tab Senarai Lampiran-->
    <div class="tab-pane fade" id="tab_3">
        <?php 
        if (isset($data->system_id)) {
            $details->attachments($systemId); 
        } else { ?>
            <div data-kt-search-element="empty" class="text-center card">
                <!--begin::Message-->
                <div class="fw-semibold py-10">
                    <div class="text-gray-600 fs-3 mb-2">Tiada Data Bagi Senarai Lampiran</div>
                    <div class="text-muted fs-6">Sila isi butiran ini untuk paparkan data...</div>
                </div>
                <!--end::Message-->
                <!--begin::Illustration-->
                <div class="text-center px-5">
                    <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-100 h-200px" />
                </div>
                <!--end::Illustration-->
            </div>
        <?php } ?>
    </div>
    <!-- end::tab Senarai Lampiran-->

    <!-- begin::tab Kronologi Permohonan-->
    <div class="tab-pane fade" id="tab_4">
        <?php 
        if (isset($data->system_id)) {
            $details->cronology($systemId); 
        } else { ?>
            <div data-kt-search-element="empty" class="text-center card">
                <!--begin::Message-->
                <div class="fw-semibold py-10">
                    <div class="text-gray-600 fs-3 mb-2">Tiada Data Bagi Kronologi Permohonan</div>
                    <div class="text-muted fs-6">Sila isi butiran ini untuk paparkan data...</div>
                </div>
                <!--end::Message-->
                <!--begin::Illustration-->
                <div class="text-center px-5">
                    <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-100 h-200px" />
                </div>
                <!--end::Illustration-->
            </div>
        <?php } ?>
    </div>
    <!-- end::tab Kronologi Permohonan-->

    <!-- begin::tab Aliran Kerja-->
    <div class="tab-pane fade" id="tab_5">
        <?php 
        if (isset($data->system_id)) {
            $details->workflow($systemId); 
        } else { ?>
            <div data-kt-search-element="empty" class="text-center card">
                <!--begin::Message-->
                <div class="fw-semibold py-10">
                    <div class="text-gray-600 fs-3 mb-2">Tiada Data Bagi Aliran Kerja</div>
                    <div class="text-muted fs-6">Sila isi butiran ini untuk paparkan data...</div>
                </div>
                <!--end::Message-->
                <!--begin::Illustration-->
                <div class="text-center px-5">
                    <img src="assets/media/illustrations/empty/06.svg" alt="" class="w-100 h-200px" />
                </div>
                <!--end::Illustration-->
            </div>
        <?php } ?>
    </div>
    <!-- end::tab Aliran Kerja-->
                    
</div>
<!--end::Tab Content-->