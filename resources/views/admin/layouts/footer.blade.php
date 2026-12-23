            <footer class="footer">
                <div class="w-100 clearfix">
                    <span>&copy; {{ date('Y') }} Aman. All rights reserved.</span>
                </div>
            </footer>
        </div>{{-- /.page-wrap --}}
    </div>{{-- /.wrapper --}}

    {{-- theme.min.js expects these three panels (scrollbars and a click handler)
         and throws an error on load and on every click if they are missing.
         We do not use them, so they stay empty and hidden. --}}
    <div class="right-sidebar" hidden></div>
    <div class="messages" hidden></div>
    <div class="chat-panel" hidden></div>

    {{-- Only the scripts the dashboard pages use --}}
    <script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <script src="{{ asset('template/plugins/popper.js/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('template/plugins/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('template/plugins/perfect-scrollbar/dist/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('template/plugins/screenfull/dist/screenfull.js') }}"></script>
    {{-- Tables with search and paging (#data_table) --}}
    <script src="{{ asset('template/plugins/datatables.net/js/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('template/plugins/datatables.net-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('template/plugins/datatables.net-responsive/js/dataTables.responsive.min.js') }}"></script>
    <script src="{{ asset('template/plugins/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('template/js/tables.js') }}"></script>
    {{-- Date picker (#datepicker) --}}
    <script src="{{ asset('template/plugins/moment/moment.js') }}"></script>
    <script src="{{ asset('template/plugins/tempusdominus-bootstrap-4/build/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    {{-- Sidebar and layout behaviour --}}
    <script src="{{ asset('template/dist/js/theme.min.js') }}"></script>
    <script>
        $(function () {
            if ($('#datepicker').length) {
                $('#datepicker').datetimepicker({ format: 'YYYY-MM-DD' });
            }
        });
    </script>
</body>
</html>
