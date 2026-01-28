<?php
include './headerLink.php';
session_start();
if (isset($_SESSION['user'])) {
    $id = isset($_GET['id']) ? $_GET['id'] : '';
} else {
    header("location:login");
}
?>
<body>
    <section class="body">

        <!-- start: header -->
        <?php
        $page = 'home';
        include './header.php';
        ?>
        <!-- end: header -->

        <div class="inner-wrapper">
            <!-- start: sidebar -->
            <?php
            include './sidebar.php';
            ?>
            <!-- end: sidebar -->

            <section role="main" class="content-body content-body-modern mt-0">
                <header class="page-header page-header-left-inline-breadcrumb">
                    <h2 class="font-weight-bold text-6">Categories</h2>
                    <div class="right-wrapper">
                        <ol class="breadcrumbs">
                            <li><span>Home</span></li>
                            <li><span>Report</span></li>
                        </ol>
                        <a class="sidebar-right-toggle" data-open="sidebar-right"><i class="fas fa-chevron-left"></i></a>
                    </div>
                </header>

                <!-- start: page -->
                <div class="row">
                    <div class="col">

                        <div class="card card-modern">
                            <div class="card-body">
                                <div class="datatables-header-footer-wrapper mt-2">
                                    <div class="datatable-header">
                                        <div class="row align-items-center mb-3">

                                            <div class="col-8 col-lg-auto ms-auto ml-auto mb-3 mb-lg-0">
                                                <div class="d-flex align-items-lg-center flex-column flex-lg-row hidden">
                                                    <label class="ws-nowrap me-3 mb-0">Filter By:</label>
                                                    <select class="form-control select-style-1 filter-by" name="filter-by">
                                                        <option value="all" selected>All</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-4 col-lg-auto ps-lg-1 mb-3 mb-lg-0">
                                                <div class="d-flex align-items-lg-center flex-column flex-lg-row">
                                                    <label class="ws-nowrap me-3 mb-0">Show:</label>
                                                    <select class="form-control select-style-1 results-per-page" name="results-per-page">
                                                        <option value="12" selected>12</option>
                                                        <option value="24">24</option>
                                                        <option value="36">36</option>
                                                        <option value="100">100</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-auto ps-lg-1">
                                                <div class="search search-style-1 search-style-1-lg mx-lg-auto">
                                                    <div class="input-group">
                                                        <input type="text" class="search-term form-control" name="search-term" id="search-term" placeholder="Search Category">
                                                        <button class="btn btn-default" type="submit"><i class="bx bx-search"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <table class="table table-ecommerce-simple table-striped mb-0" id="datatable-ecommerce-list" style="min-width: 550px;">

                                        <thead>
                                            <tr>

                                                <th width="30%">Heading</th>
                                                <th width="30%">Sub Heading</th>
                                                <th width="20%">Image</th>

                                                <th width="20%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            require_once ('DB.php');
                                            $sql = "SELECT * FROM company ORDER BY `order` ASC";
                                            $result = mysqli_query($conn, $sql);
                                            // output data of each row
                                            while ($row = mysqli_fetch_array($result)) {
                                                ?>
                                                <tr>

                                                    <td><strong><?php echo $row ['heading']; ?></strong></td>
                                                    <td><strong><?php echo $row ['subheading']; ?></strong></td>
                                                    <td class="align-middle white-space-nowrap path">         
                                                        <img src="<?php echo $row ['image']; ?>" style="width: 50px"alt="" />
                                                    </td> 

                                                    <td class="actions">
                                                        <a href="change_order.php?id=<?php echo $row['id']; ?>&direction=up" title="Move Up">
                                                            <i class="fas fa-arrow-up"></i>
                                                        </a>
                                                        <a href="change_order.php?id=<?php echo $row['id']; ?>&direction=down" title="Move Down">
                                                            <i class="fas fa-arrow-down"></i>
                                                        </a>
                                                        <a href="#!" id="<?php echo $row ['id']; ?>"title="Delete"  class="on-default remove-row deleteBtn"><i class="far fa-trash-alt"></i></a>
                                                        <a href="add_company_details?cid=<?php echo $row ['id']; ?>"title="Add Company Details"  class="on-default remove-row"><i class="fa fa-add"></i></a>
                                                        <a href="add_ventures_image?cid=<?php echo $row ['id']; ?>"title="Add Ventures image"  class="on-default remove-row"><i class="fa fa-add"></i></a>
                                                    </td>
                                                </tr>

                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <hr class="solid mt-5 opacity-4">
                                    <div class="datatable-footer">
                                        <div class="row align-items-center justify-content-between mt-3">

                                            <div class="col-lg-auto text-center order-3 order-lg-2">
                                                <div class="results-info-wrapper"></div>
                                            </div>
                                            <div class="col-lg-auto order-2 order-lg-3 mb-3 mb-lg-0">
                                                <div class="pagination-wrapper"></div>
                                            </div>
                                        </div>
                                    </div>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                    <!-- end: page -->
            </section>
        </div>

    </section>
    <?php
    include './footerLink.php';
    ?>
    <script type="text/javascript">


        $(document).ready(function () {



            $('.deleteBtn').click(function () {
                var id = $(this).attr("id");
                if (confirm("Are you sure you want to delete this ?" + id)) {
                    $.ajax({
                        type: "POST",
                        url: "delete_company.php",
                        data: ({
                            id: id
                        }),
                        cache: false,
                        success: function (value) {
//                                $("#data_table").html(value);
                            location.reload();
                        }
                    });
                } else {
                    return false;
                }
            });
        });


    </script>
</body>

</html>