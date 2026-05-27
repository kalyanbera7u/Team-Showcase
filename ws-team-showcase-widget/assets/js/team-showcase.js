(function($){
    'use strict';

    function initWrap($wrap){
        if($wrap.data('wstsw-ready')) return;
        $wrap.data('wstsw-ready', true);
        setTimeout(function(){ $wrap.addClass('wstsw-loaded'); }, 900);

        var state = { term:'', search:'', loading:false };

        function request(page, append){
            if(state.loading) return;
            state.loading = true;
            $wrap.addClass('is-loading');
            $.post(WSTSW_DATA.ajax_url, {
                action: 'wstsw_filter_team',
                nonce: WSTSW_DATA.nonce,
                page: page || 1,
                term: state.term,
                search: state.search,
                settings: $wrap.attr('data-settings')
            }).done(function(res){
                if(!res || !res.success) return;
                if(append){ $wrap.find('.wstsw-grid').append(res.data.html); }
                else { $wrap.find('.wstsw-grid').html(res.data.html); }
                $wrap.attr('data-page', res.data.page).attr('data-max', res.data.max_pages);
                renderPagination(res.data.page, res.data.max_pages);
                animateCards();
            }).always(function(){
                state.loading = false;
                $wrap.removeClass('is-loading');
            });
        }

        function renderPagination(page, max){
            var type = $wrap.data('pagination');
            var loadMoreHtml = $wrap.attr('data-load-more-html') || '<span class="wstsw-load-more-text">Load More</span>';
            var $pg = $wrap.find('.wstsw-pagination').empty();
            if(max <= 1 || type === 'none') return;
            function disabled(cond){ return cond ? ' disabled' : ''; }
            function btn(cls, label, target, dis){ $pg.append('<button class="wstsw-page '+cls+'" data-page="'+target+'"'+disabled(dis)+'>'+label+'</button>'); }
            if(['numbers','arrows_numbers','prev_next_numbers','first_last_arrows_numbers'].indexOf(type) !== -1){
                if(type === 'first_last_arrows_numbers') btn('wstsw-first', 'First', 1, page === 1);
                if(type === 'arrows_numbers' || type === 'first_last_arrows_numbers') btn('wstsw-prev', '&larr;', Math.max(1, page-1), page === 1);
                if(type === 'prev_next_numbers') btn('wstsw-prev', 'Prev', Math.max(1, page-1), page === 1);
                for(var i=1;i<=max;i++) $pg.append('<button class="wstsw-page '+(i===page?'active':'')+'" data-page="'+i+'">'+i+'</button>');
                if(type === 'arrows_numbers' || type === 'first_last_arrows_numbers') btn('wstsw-next', '&rarr;', Math.min(max, page+1), page === max);
                if(type === 'prev_next_numbers') btn('wstsw-next', 'Next', Math.min(max, page+1), page === max);
                if(type === 'first_last_arrows_numbers') btn('wstsw-last', 'Last', max, page === max);
            } else {
                if(page < max) $pg.append('<button class="wstsw-load-more" type="button">'+loadMoreHtml+'</button>');
            }
        }

        function animateCards(){
            $wrap.find('.wstsw-card').each(function(i){
                var el = this;
                el.style.opacity = '0';
                el.style.transform = 'translateY(16px)';
                setTimeout(function(){
                    el.style.transition = 'opacity .45s ease, transform .45s ease';
                    el.style.opacity = '1';
                    el.style.transform = 'translateY(0)';
                    setTimeout(function(){
                        el.style.transition = '';
                        el.style.transform = '';
                    }, 520);
                }, i * 70);
            });
        }
        animateCards();

        $wrap.on('click', '.wstsw-filter', function(){
            $wrap.find('.wstsw-filter').removeClass('active');
            $(this).addClass('active');
            state.term = $(this).data('term') || '';
            request(1, false);
        });

        var searchTimer;
        $wrap.on('input', '.wstsw-search', function(){
            clearTimeout(searchTimer);
            state.search = $(this).val();
            searchTimer = setTimeout(function(){ request(1, false); }, 350);
        });

        $wrap.on('click', '.wstsw-load-more', function(){
            var next = parseInt($wrap.attr('data-page'), 10) + 1;
            request(next, true);
        });

        $wrap.on('click', '.wstsw-page', function(){ if($(this).is(':disabled')) return; request(parseInt($(this).data('page'), 10), false); });

        if($wrap.data('pagination') === 'infinite'){
            $(window).on('scroll.wstsw', function(){
                if(state.loading) return;
                var page = parseInt($wrap.attr('data-page'), 10), max = parseInt($wrap.attr('data-max'), 10);
                if(page >= max) return;
                if($(window).scrollTop() + $(window).height() > $wrap.offset().top + $wrap.outerHeight() - 200){
                    request(page + 1, true);
                }
            });
        }
    }

    $(document).on('click keypress', '[data-wstsw-open]', function(e){
        if(e.type === 'keypress' && e.which !== 13) return;
        var id = $(this).data('wstsw-open');
        var $modal = $('#' + id);
        if(!$modal.length) return;
        // Important: cards use transform/overflow for animation. A fixed modal inside a transformed card
        // behaves like it is trapped inside that card. Move it to <body> before opening.
        if(!$modal.parent().is('body')){
            $modal.appendTo('body');
        }
        $modal.addClass('is-open').attr('aria-hidden', 'false');
        $('body').addClass('wstsw-modal-active');
        e.preventDefault();
        e.stopPropagation();
    });

    $(document).on('click', '[data-wstsw-close], .wstsw-modal-overlay', function(e){
        $(this).closest('.wstsw-modal').removeClass('is-open').attr('aria-hidden', 'true');
        $('body').removeClass('wstsw-modal-active');
    });

    $(document).on('keyup', function(e){
        if(e.key === 'Escape'){
            $('.wstsw-modal.is-open').removeClass('is-open').attr('aria-hidden', 'true');
            $('body').removeClass('wstsw-modal-active');
        }
    });

    $(window).on('elementor/frontend/init', function(){
        elementorFrontend.hooks.addAction('frontend/element_ready/ws_team_showcase.default', function($scope){ initWrap($scope.find('.wstsw-wrap')); });
    });
    $(function(){ $('.wstsw-wrap').each(function(){ initWrap($(this)); }); });
})(jQuery);

// Prevent normal card links from also opening the whole-card popup.
jQuery(document).on('click', '.wstsw-card a', function(e){ e.stopPropagation(); });

// v1.1.1 dark mode icon-only switch
jQuery(document).on('click', '.wstsw-dark-toggle', function(e){
    e.preventDefault();
    var $btn = jQuery(this), $wrap = $btn.closest('.wstsw-wrap');
    $wrap.toggleClass('is-dark');
    $btn.attr('aria-pressed', $wrap.hasClass('is-dark') ? 'true' : 'false');
    $btn.attr('aria-label', $wrap.hasClass('is-dark') ? 'Switch to light mode' : 'Switch to dark mode');
});
