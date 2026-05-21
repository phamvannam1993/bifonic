<link rel="stylesheet" href="/assets/css/admin/main.css">
<div class="change_content">
    <ul class="change_content_ul">
        <li class="change_content_li" data-active="1"><?php echo $title ?></li>
    </ul>
    <div class="main_change">
        <div class="doing">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <a class="btn btn-primary" href="/admin/page_meta/form/0">Thêm mới<a>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th class="text-center" style="width: 50px;">ID</th>
                                        <th class="text-center">Tên</th>
                                        <th class="text-center">Meta title</th>
                                        <th class="text-center">Meta Des</th>
                                        <th class="text-center">URL</th>
                                        <th>Ngày đăng</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($datas as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td class="text-center"><?= $key+1; ?></td>
                                            <td class="text-center"><?= $val['id']; ?></td>
                                            <td class="text-center"><?= $val['name']; ?></td>
                                            <td><?= $val['meta_title'] ?></td>
                                            <td><?= $val['meta_des'] ?></td>
                                            <td><?= $val['url'] ?></td>
                                            <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/page_meta/form/<?= $val['id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa danh mục"><i class="fa fa-pencil"></i> Sửa</button>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="row mx-3 justify-content-between">
                            <div class="d-md-flex justify-content-between align-items-center flex-wrap mt-3">
                                <!-- Hiển thị số lượng -->
                                <div class="dt-info mb-2">
                                    Hiển thị <?= $firstItem ?> đến <?= $lastItem ?> trong tổng số <?= $total ?> mục
                                </div>

                                <!-- Phân trang -->
                                <div class="dt-paging">
                                    <nav aria-label="pagination">
                                        <ul class="pagination">
                                            <!-- Previous -->
                                            <li class="dt-paging-button page-item <?= ($page == 1) ? 'disabled' : '' ?>">
                                                <a class="page-link previous" href="<?= $previousPageUrl ?? '#' ?>">
                                                    <i class="icon-base bx bx-chevron-left icon-18px"></i>
                                                </a>
                                            </li>

                                            <!-- Pages -->
                                            <?php foreach ($pagesToShow as $p): ?>
                                                <?php if ($p === '...'): ?>
                                                    <li class="page-item disabled"><span class="page-link">...</span></li>
                                                <?php else: ?>
                                                    <li class="dt-paging-button page-item <?= ($p == $page) ? 'active' : '' ?>">
                                                        <a class="page-link" href="<?= pageUrl($p) ?>"><?= $p ?></a>
                                                    </li>
                                                <?php endif; ?>
                                            <?php endforeach; ?>

                                            <!-- Next -->
                                            <li class="dt-paging-button page-item <?= ($page == $totalPage) ? 'disabled' : '' ?>">
                                                <a class="page-link next" href="<?= $nextPageUrl ?? '#' ?>">
                                                    <i class="icon-base bx bx-chevron-right icon-18px"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>                                               
</div>
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
