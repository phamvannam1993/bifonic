<link rel="stylesheet" href="/assets/css/admin/main.css">
<style>
    .order {
        width: 50px;
        padding-right: 0px;
        padding-left: 10px;
        text-align: center;
    }
</style>
<div class="change_content">
    <ul class="change_content_ul">
        <li class="change_content_li" data-active="1"><?php echo $title ?></li>
    </ul>
    <div class="main_change">
        <div class="doing">
            <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                    <div class="card-body">
                        <a class="btn btn-primary" href="/admin/char-top/form/0">Thêm mới<a>
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 50px;">STT</th>
                                        <th class="text-center" style="width: 50px;">ID</th>
                                        <th>Tên</th>
                                        <th>Tiêu đề</th>
                                        <th>Đường dẫn chuyển hướng</th>
                                        <th>Số lượt xem</th>
                                        <th>Số lượt like</th>
                                        <th>Số lượt dislike</th>
                                        <th>Ngày đăng</th>
                                        <th>Trạng thái</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($list as $key  => $val) { ?>
                                        <tr class="box-<?=$val['id']?>">
                                            <td class="text-center"><?= $key + 1?></td>
                                            <td class="text-center"><?= $val['id']; ?></td>
                                            <td><?= $val['name'] ?></td>
                                            <td><?= $val['title'] ?></td>
                                            <td><?= $val['link_redirect'] ?></td>
                                            <td><?= $val['number_view'] ?></td>
                                            <td><?= $val['number_like'] ?></td>
                                            <td><?= $val['number_dislike'] ?></td>
                                            <td><?= date('d-m-Y', strtotime($val['created_at'])) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <a href="/admin/char-top/form/<?= $val['id']; ?>">
                                                        <button style="font-size: 16px;" class="btn btn-primary" type="button" data-toggle="tooltip" title="Sửa"><i class="fa fa-pencil"></i> Sửa</button>
                                                    </a>
                                                    <a class="btn btn-danger" style="margin-left: 20px;" onclick="deleteData('<?= $val['name']; ?>', <?= $val['id']; ?>, '/admin/char-top/delete')">Xóa</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>                                               
</div>
<?php  $this->load->view("back-end/modal/modal_delete"); ?>
<script>
    $(".order").change(function() {
        var id = $(this).attr("data-id")
        var value = $(this).val()
        $.ajax({
            url: '/Category/updateOrder',
            type: 'POST',
            dataType: 'json',
            data: {
                id:id,
                order:value
            }
        }).done(function(ketqua) { 

        })
    })
</script>