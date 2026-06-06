var tables = [];

$(document).ready(function(){

    function setup_main_table(element) {
        var search = false;
        
        if(element){
            search = element.classList.contains('search');
        }
        
        var table = $(element).DataTable({
            "bLengthChange": false,
            "pageLength": 25,
            searching: search,
            "columnDefs": [
                {
                    "targets": "_all", 
                    "type": "num", 
                    "render": function(data, type, row) {
                        if (row['col_val'] !== undefined && row['col_val'] !== null) {
                            return type === 'sort' ? parseFloat(row['col_val']) : row['col_val'];
                        } else {
                            return data;
                        }
                    }
                }
            ],
            "rowCallback": function(row, data, index) {
                if ($(row).css('display') === 'none') {
                    $(row).css('display', 'none');
                }
            },
            "language": {
                "paginate": {
                    "next": `Next <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M4.16699 9.99984H15.8337M15.8337 9.99984L10.0003 4.1665M15.8337 9.99984L10.0003 15.8332" stroke="#141F2B" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg>`,    
                    "previous": `<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M15.8337 9.99984H4.16699M4.16699 9.99984L10.0003 15.8332M4.16699 9.99984L10.0003 4.1665" stroke="#141F2B" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/></svg> Previous`
                }
            }
        });

        table.on('draw', function() {
            setup_table_drop_listeners();
        });

        return table;
    }

    setup_table_drop_listeners();

    // Loop through all tables with the class "tm_datatable"
    $('.tm_datatable').each(function() {
        // Initialize DataTables for each table and store the instance in the tables array
        var table = setup_main_table(this);
        tables.push(table);
    });

    $('#tm_tabs:not(.no_click) .filter').click(function(){
        $('#tm_tabs .filter').removeClass('active');
        $(this).addClass('active');

        var thisattr = $(this).attr('data');
        if(!thisattr){
            $('.main_table tbody tr').show();
        } else {
            $('.main_table tbody tr').hide();
            $(`.main_table tbody tr.${thisattr}`).show();
        }

        // Destroy all DataTable instances and re-initialize them
        for (let i = 0; i < tables.length; i++) {
            tables[i].destroy();
            tables[i] = setup_main_table($('.tm_datatable').eq(i));
        }
    });
});

function setup_table_drop_listeners() {
    for(let i of document.querySelectorAll('.tm_table tr td.face_row')){
        i.onclick =  ()=>{
            i.parentElement.classList.toggle('dropped');
        };
    }
}
