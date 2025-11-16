<footer>
    <div class="footer clearfix mb-0 text-muted">
        <div class="float-start">
            <p>2023 &copy; iSmart</p>
        </div>
        <div class="float-end">
            <p>Contact : <span class="text-danger"> Piyush Patel (9974640678)</p>
        </div>
    </div>
</footer>
</div>
</div>
<script src="{{ url('Admin/assets/js/bootstrap.js')}}"></script>
<script src="{{ url('Admin/assets/js/app.js')}}"></script>
<!-- Need: Apexcharts -->
<script src="{{ url('Admin/assets/extensions/apexcharts/apexcharts.min.js')}}"></script>
<script src="{{ url('Admin/assets/js/pages/dashboard.js')}}"></script>


<script src="{{url('Admin/assets/vendors/jquery/jquery.min.js')}}"></script>
<script src="{{url('Admin/assets/vendors/jquery-datatables/jquery.dataTables.min.js')}}"></script>
<script src="{{url('Admin/assets/vendors/jquery-datatables/jquery.dataTables.bootstrap5.min.js')}}"></script>
<script src="{{url('Admin/assets/js/dataTables.buttons.min.js')}}"></script>
<script src="{{url('Admin/assets/js/jszip.min.js')}}"></script>
<script src="{{url('Admin/assets/js/buttons.html5.min.js')}}"></script>
<script src="{{url('Admin/assets/vendors/fontawesome/all.min.js')}}"></script>

<script>
    var tblResolve = $("#table1").DataTable({
        dom : 'Brftlp',
        "pageLength": 20,
        buttons : [
            {
                extend: 'excel',
                className: 'btn btn-outline-success',
                filename: 'Data',
                title:''
            },
            {
                extend: 'csv',
                className: 'btn btn-outline-primary',
                filename: 'Data',
                title:''
            }
        ],
        "aaSorting":[],
        "ordering":false,
        //"bInfo":false
    });
</script>

<script>
    $(document).ready(function() {
        $('#tblFamilyMembers').DataTable({
            dom: 'Bfrtip',
            "pageLength": 15,
            /* "createdRow": function( row, data, dataIndex ) {
                if ( data[4] == "FAMILY HEAD" ) {
                    $(row).css('background-color','#d2ecff');
                }
            }, */
            "fnRowCallback": function(nRow, aData, iDisplayIndex, iDisplayIndexFull) {
                if (aData[4] == "FAMILY HEAD") {
                    $('td', nRow).css('background-color', '#d2ecff');
                }/*  else if (aData[2] == "4") {
                    $('td', nRow).css('background-color', 'Orange');
                } */
            },
            buttons : [
            {
                extend: 'excel',
                className: 'btn btn-outline-success',
                filename: 'Family Members Details',
                title:'Family Members Details',
                customize: function (xlsx)
                {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    // Loop over the cells in column `E`
                    var loop = 0;
                    $('row c[r^="E"]', sheet).each( function () {
                        if ( $('is t', this).text() == 'FAMILY HEAD' ) {
                            $(this).attr('s', '20');
                        }
                    });
                },
                //messageTop: "List of SIMs"
            },
            /* {
                extend: 'csv',
                className: 'btn btn-outline-primary',
                filename: 'Data',
                title:''
            } */
            ],
        "aaSorting":[],
        "ordering":false,
        });
    });
</script>

</body>

</html>
