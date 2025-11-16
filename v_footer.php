      <!--begin::Footer-->
      <footer class="app-footer">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Anything you want</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2014-2025&nbsp;
          <a href="https://adminlte.io" class="text-decoration-none">AdminLTE.io</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <!-- jQuery -->
    <script src="<?= base_url(); ?>public/assets/plugins/jquery/jquery.min.js"></script>
    <!-- Bootstrap 4 -->
    <script src="<?= base_url(); ?>public/assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables  & Plugins -->
    <script src="<?= base_url(); ?>public/assets/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/jszip/jszip.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/pdfmake/pdfmake.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/pdfmake/vfs_fonts.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
    <script src="<?= base_url(); ?>public/assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    


    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="<?= base_url(); ?>public/assets/js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)--><!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        if (sidebarWrapper && OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <script>
      $(function () {
      $('#myTableLimbah').DataTable( {
          "scrollX": false,
          // 
          aLengthMenu: [
          [15, 25, 50, 100, 200, -1],
          [15, 25, 50, 100, 200, "All"]
        ],
        iDisplayLength: 10,
        dom: 'lBfrtip',
          buttons: [
              {
                extend : 'copy'  
              },
              {
                extend : 'csv',
                title: "Data Limbah"
              },
              {
                extend : 'excel',
                title: "Data Limbah",
              },
              {
                extend : 'pdf',
                title: "Data Limbah",
                orientation: 'landscape',
                pageSize: 'A4'
              },
              {
              extend: "print",
              title: "Data Pengajuan",
              customize: function(win)
                {
  
                  var last = null;
                  var current = null;
                  var bod = [];
  
                  var css = '@page { size: landscape; }',
                      head = win.document.head || win.document.getElementsByTagName('head')[0],
                      style = win.document.createElement('style');
  
                  style.type = 'text/css';
                  style.media = 'print';
  
                  if (style.styleSheet)
                  {
                    style.styleSheet.cssText = css;
                  } 
                  else
                  {
                    style.appendChild(win.document.createTextNode(css));
                  }
  
                  head.appendChild(style);
                }
              },
          ]
          // 
      } );
      $('#myTableDisposalLimbah').DataTable( {
          "scrollX": false,
          // 
          aLengthMenu: [
          [15, 25, 50, 100, 200, -1],
          [15, 25, 50, 100, 200, "All"]
        ],
        iDisplayLength: 10,
        dom: 'lBfrtip',
          buttons: [
              {
                extend : 'copy'  
              },
              {
                extend : 'csv',
                title: "Data Limbah"
              },
              {
                extend : 'excel',
                title: "Data Limbah",
              },
              {
                extend : 'pdf',
                title: "Data Limbah",
                orientation: 'landscape',
                pageSize: 'A4'
              },
              {
              extend: "print",
              title: "Data Pengajuan",
              customize: function(win)
                {
  
                  var last = null;
                  var current = null;
                  var bod = [];
  
                  var css = '@page { size: landscape; }',
                      head = win.document.head || win.document.getElementsByTagName('head')[0],
                      style = win.document.createElement('style');
  
                  style.type = 'text/css';
                  style.media = 'print';
  
                  if (style.styleSheet)
                  {
                    style.styleSheet.cssText = css;
                  } 
                  else
                  {
                    style.appendChild(win.document.createTextNode(css));
                  }
  
                  head.appendChild(style);
                }
              },
          ]
          // 
      } );
      //disposal limbah
      $(document).on('click', '#id_angkutID', function() {
          var id=$(this).attr('vid');
          console.log(id);
          $.ajax({
              url : "<?php echo site_url('limbah/act_disposallimbah');?>",
              method : "POST",
              data : {id: id},
              async : true,
              dataType : 'json',
              success: function(data){   
                  for(i=0; i<data.length; i++){
                    $('#idkode_festronik').val(data[i].kode_festronik);
                    //$('#idkode_festronik').val(data[i].kode_festronik);
                    $('#idkode_limbah').val(data[i].kode_limbah);
                    $('#idnama_limbah').val(data[i].nama_limbah);
                    $('#idjumlah_limbah').val(data[i].jumlah_limbah);
    
                  }
              }
          });
          return false;
      });
      });
      
    </script>
    <!--end::OverlayScrollbars Configure-->
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
