/**
 *
 * You can write your JS code here, DO NOT touch the default style file
 * because it will make it harder for you to update.
 *
 */

"use strict";

var sidebar_dropdown = function() {
    if($(".sidebar-body").length) {
    //   $(".sidebar-body").niceScroll(sidebar_nicescroll_opts);
    //   sidebar_nicescroll = $(".sidebar-body").getNiceScroll();
      $(".sidebar-body .sidebar-menu li a.has-dropdown").off('click').on('click', function() {
        var me = $(this);
        var parentLi = me.parent();
        var parentUl = parentLi.parent();
        if(!parentLi.hasClass('active')){
                parentLi.addClass('active');
                $(parentUl).find('li.active > .dropdown-menu').not(me).slideUp(300, function() {
                    $(parentUl).find('li.active').not(parentLi).removeClass('active');
                        me.parent().find('> .dropdown-menu').slideDown(300, function() {
                      return false;
                    });
                    return false;
                });
                // update_sidebar_nicescroll();
        }
        else{
            parentLi.removeClass('active');
            parentLi.find('> .dropdown-menu').slideUp(300, function() {
              return false;
            });
            // update_sidebar_nicescroll();
        }
        return false;
      });

      $('.sidebar-body .sidebar-menu li.active > .dropdown-menu').slideDown(500, function() {
        // update_sidebar_nicescroll();
        return false;
      });
    }
  }
  sidebar_dropdown();
