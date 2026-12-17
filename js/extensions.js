var formatExtensionsState = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    colvar = colvar == 'activated_enabled' ? '<span class="label label-success">'+i18n.t('extensions.activated_enabled')+'</span>' :
    colvar = colvar == 'activated_disabled' ? '<span class="label label-danger">'+i18n.t('extensions.activated_disabled')+'</span>' : 
    colvar = colvar == 'terminated_waiting_to_uninstall_on_reboot' ? '<span class="label label-info">'+i18n.t('extensions.terminated_waiting_to_uninstall_on_reboot')+'</span>' : 
    colvar = colvar == 'activated_waiting_for_user' ? '<span class="label label-warning">'+i18n.t('extensions.activated_waiting_for_user')+'</span>' : 
    colvar = colvar == 'waiting_for_approval' ? '<span class="label label-warning">'+i18n.t('extensions.waiting_for_approval')+'</span>' : 
    colvar = (colvar == 'blocked' ? '<span class="label label-danger">'+i18n.t('extensions.blocked')+'</span>' : 
    colvar = colvar)
    col.html(colvar)
}

/**
 * Extensions state filter
 */
var extensions_state_filter = function(colNumber, d) {
    if (d.search.value.match(/^extensions_blocked$/)) {
        d.columns[colNumber].search.value = 'blocked';
        d.search.value = '';
    }
    
    if (d.search.value.match(/^extensions_activated_disabled$/)) {
        d.columns[colNumber].search.value = 'activated_disabled';
        d.search.value = '';
    }
    
    if (d.search.value.match(/^extensions_activated_waiting_for_user$/)) {
        d.columns[colNumber].search.value = 'activated_waiting_for_user';
        d.search.value = '';
    }
    
    if (d.search.value.match(/^extensions_waiting_for_approval$/)) {
        d.columns[colNumber].search.value = 'waiting_for_approval';
        d.search.value = '';
    }
    
    if (d.search.value.match(/^extensions_activated_enabled$/)) {
        d.columns[colNumber].search.value = 'activated_enabled';
        d.search.value = '';
    }
    
    if (d.search.value.match(/^extensions_terminated_waiting_to_uninstall_on_reboot$/)) {
        d.columns[colNumber].search.value = 'terminated_waiting_to_uninstall_on_reboot';
        d.search.value = '';
    }
}
