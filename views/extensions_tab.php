
<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/extensions/extensions" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/extensions/extensions_report" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<h2><i class="fa fa-puzzle-piece"></i> <span data-i18n="extensions.clienttab"></span></h2>
<div id="extensions-tab_info"></div>
<div id="extensions-tab"></div>

<script>
$(document).on('appReady', function(){
    var esc = function(s) {
        return $('<div>').text(s == null ? '' : String(s)).html();
    };

    $.getJSON(appUrl + '/module/extensions/get_data/' + serialNumber, function(data){
        // Set count of extensions
        $('#extensions-cnt').text(data.length);
        var skipThese = ['name'];
        $.each(data, function(i,d){

            // Generate rows from data
            var rows = ''
            var inforows = ''
            var stateBadgeHtml = ''
            for (var prop in d){
                // Skip skipThese
                if(skipThese.indexOf(prop) == -1){

                    if ((d[prop] == '' || d[prop] == null || d[prop] == "none" || prop == '' || (prop == "extension_policies" && d[prop] == "[]")) && d[prop] !== 0){
                           // Do nothing for empty values to blank them
                    } else if (prop == "boot_uuid"){
                        inforows = inforows + '<tr><th>'+esc(i18n.t('extensions.'+prop))+'</th><td>'+esc(d[prop])+'</td></tr>';
                    } else if (prop == "developer_mode" && d[prop] == 0){
                        inforows = inforows + '<tr><th>'+esc(i18n.t('extensions.'+prop))+'</th><td>'+esc(i18n.t('no'))+'</td></tr>';
                    } else if (prop == "developer_mode" && d[prop] == 1){
                        inforows = inforows + '<tr><th>'+esc(i18n.t('extensions.'+prop))+'</th><td><span class="label label-danger">'+esc(i18n.t('yes'))+'</span></td></tr>';
                    } else if (prop == "extension_policies" && d[prop] !== "[]"){
                        // Escape first, then format newlines (whitespace-only replacements).
                        var policyHtml = esc(d[prop])
                            .replace(/\n      /g,'<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;')
                            .replace(/\n     /g,'<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;')
                            .replace(/\n    /g,'<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;')
                            .replace(/\n   /g,'<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;')
                            .replace(/\n  /g,'<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;')
                            .replace(/\n /g,'<br>&nbsp;&nbsp;&nbsp;&nbsp;');
                        inforows = inforows + '<tr><th>'+esc(i18n.t('extensions.'+prop))+'</th><td>'+policyHtml+'</td></tr>';

                    // Label the system extension state beside the name (i18n / enum only)
                    } else if (prop == "state" && d[prop] == "activated_enabled"){
                        stateBadgeHtml = '<span class="label label-success">'+esc(i18n.t('extensions.'+d[prop]))+'</span>';
                    } else if (prop == "state" && (d[prop] == "activated_disabled" || d[prop] == "blocked")){
                        stateBadgeHtml = '<span class="label label-danger">'+esc(i18n.t('extensions.'+d[prop]))+'</span>';
                    } else if (prop == "state" && d[prop] == "terminated_waiting_to_uninstall_on_reboot"){
                        stateBadgeHtml = '<span class="label label-info">'+esc(i18n.t('extensions.'+d[prop]))+'</span>';
                    } else if (prop == "state" && (d[prop] == "activated_waiting_for_user" || d[prop] == "waiting_for_approval")){
                        stateBadgeHtml = '<span class="label label-warning">'+esc(i18n.t('extensions.'+d[prop]))+'</span>';
                    } else if (prop == "state"){
                        stateBadgeHtml = esc(d[prop]);

                    } else {
                        rows = rows + '<tr><th>'+esc(i18n.t('extensions.'+prop))+'</th><td>'+esc(d[prop])+'</td></tr>';
                    }
                }
            }

            var $h4 = $('<h4>')
                .append($('<i>').addClass('fa fa-puzzle-piece'))
                .append(document.createTextNode(' ' + String(d.name || '')));
            if (stateBadgeHtml) {
                $h4.append(document.createTextNode(' — ')).append($.parseHTML(stateBadgeHtml));
            }

            $('#extensions-tab')
                .append($h4)
                .append($('<div style="max-width:1350px;">')
                    .addClass('table-responsive')
                    .append($('<table>')
                        .addClass('table table-striped table-condensed')
                        .append($('<tbody>')
                            .append(rows))))

            // Only show inforows of not empty
            if (inforows !== ""){
                $('#extensions-tab_info')
                    .append($('<div style="max-width:850px;">')
                        .append($('<table>')
                            .addClass('table table-striped table-condensed')
                            .append($('<tbody>')
                                .append(inforows))))
            }
        })
    });
});
</script>
