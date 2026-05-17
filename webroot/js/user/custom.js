$(function () {
    initCopyBtn();
});

function initCopyBtn(){
    var clipboard = new ClipboardJS('.copy-btn');

    clipboard.on('success', function(e) {
        $(e.trigger).html('COPIED');
        var obj = $(e.trigger);
        setTimeout(function(){
            obj.html('Copy To Clipboard');
        },3000);

        e.clearSelection();
    });
}

function openTab(evt, tabName) {
  // alert(tabName);
    // Declare all variables
    var i, tabcontent, tablinks;

    // Get all elements with class="tabcontent" and hide them
    tabcontent = document.getElementsByClassName("tabcontent");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }

    // Get all elements with class="tablinks" and remove the class "active"
    tablinks = document.getElementsByClassName("tablinks");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }

    // Show the current tab, and add an "active" class to the link that opened the tab
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}

//open the tooltip for all the data-toggle attributes
$(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
});
