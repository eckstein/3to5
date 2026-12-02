/**
 * Pledge form and counter.
 *
 * The form works without JavaScript (it posts to admin-post.php). With
 * JavaScript it submits in place and shows the thank-you message. The
 * counter is refreshed from the REST API so it stays current on cached pages.
 */
( function () {
    'use strict';

    var config = window.threeToFivePledge || {};

    function formatNumber( n ) {
        try {
            return n.toLocaleString();
        } catch ( e ) {
            return String( n );
        }
    }

    function updateCounters( count ) {
        document.querySelectorAll( '.pledge-count' ).forEach( function ( el ) {
            var total = count + ( parseInt( el.getAttribute( 'data-extra' ), 10 ) || 0 );
            var goal = parseInt( el.getAttribute( 'data-goal' ), 10 ) || 0;
            var minimum = parseInt( el.getAttribute( 'data-minimum' ), 10 ) || 0;
            var number = el.querySelector( '.pledge-count__number' );
            if ( number ) {
                number.textContent = formatNumber( total );
            }
            if ( goal ) {
                var fill = el.querySelector( '.pledge-count__fill' );
                var bar = el.querySelector( '.pledge-count__bar' );
                if ( fill ) {
                    fill.style.width = Math.min( 100, Math.round( total / goal * 100 ) ) + '%';
                }
                if ( bar ) {
                    bar.setAttribute( 'aria-valuenow', Math.min( total, goal ) );
                }
            }
            el.hidden = total < minimum;
        } );
    }

    function refreshCount() {
        if ( ! config.countUrl || ! document.querySelector( '.pledge-count' ) || ! window.fetch ) {
            return;
        }
        fetch( config.countUrl, { credentials: 'omit', cache: 'no-store' } )
            .then( function ( r ) { return r.ok ? r.json() : null; } )
            .then( function ( data ) {
                if ( data && typeof data.count === 'number' ) {
                    updateCounters( data.count );
                }
            } )
            .catch( function () {} );
    }

    function showError( form, message ) {
        var box = form.querySelector( '.pledge__error' );
        box.textContent = message;
        box.hidden = false;
        box.scrollIntoView( { behavior: 'smooth', block: 'center' } );
    }

    function clientCheck( form ) {
        var f = form.elements;
        if ( ! f.first_name.value.trim() || ! f.last_name.value.trim() ) {
            return [ f.first_name.value.trim() ? f.last_name : f.first_name, 'Please enter your first and last name.' ];
        }
        if ( ! f.email.value.trim() && ! f.phone.value.trim() ) {
            return [ f.email, 'Please give us an email or a phone number so we can reach you.' ];
        }
        if ( f.email.value.trim() && ! f.email.checkValidity() ) {
            return [ f.email, 'That email address doesn’t look right.' ];
        }
        if ( f.phone.value.trim() && f.phone.value.replace( /\D+/g, '' ).length < 10 ) {
            return [ f.phone, 'Please enter a phone number with area code.' ];
        }
        if ( ! f.town.value.trim() ) {
            return [ f.town, 'Please tell us your city or town.' ];
        }
        if ( ! f.voter.checked ) {
            return [ f.voter, 'Please confirm you are, or will be, registered to vote in Lewis County.' ];
        }
        return null;
    }

    function initForm( form ) {
        var wrap = form.closest( '.pledge' );
        var success = wrap.querySelector( '.pledge__success' );
        var button = form.querySelector( '.pledge__submit' );

        form.addEventListener( 'submit', function ( event ) {
            if ( ! config.submitUrl || ! window.fetch || ! window.FormData ) {
                return; // Plain form post.
            }
            event.preventDefault();

            var problem = clientCheck( form );
            if ( problem ) {
                showError( form, problem[ 1 ] );
                problem[ 0 ].focus();
                return;
            }

            form.querySelector( '.pledge__error' ).hidden = true;
            button.disabled = true;
            button.classList.add( 'is-busy' );

            fetch( config.submitUrl, {
                method: 'POST',
                body: new FormData( form ),
                credentials: 'omit'
            } )
                .then( function ( r ) {
                    return r.json().catch( function () { return {}; } ).then( function ( data ) {
                        return { ok: r.ok, data: data };
                    } );
                } )
                .then( function ( res ) {
                    if ( res.ok && res.data.ok ) {
                        form.hidden = true;
                        success.hidden = false;
                        success.focus();
                        if ( typeof res.data.count === 'number' ) {
                            updateCounters( res.data.count );
                        }
                        return;
                    }
                    if ( res.data && res.data.message ) {
                        showError( form, res.data.message );
                        return;
                    }
                    // The REST API was blocked or failed: fall back to a plain post.
                    form.submit();
                } )
                .catch( function () {
                    form.submit();
                } )
                .then( function () {
                    button.disabled = false;
                    button.classList.remove( 'is-busy' );
                } );
        } );
    }

    function init() {
        document.querySelectorAll( '.pledge__form' ).forEach( initForm );
        refreshCount();
        var thanks = document.querySelector( '.pledge__success:not([hidden])' );
        if ( thanks ) {
            thanks.focus();
        }
    }

    if ( document.readyState === 'loading' ) {
        document.addEventListener( 'DOMContentLoaded', init );
    } else {
        init();
    }
}() );
