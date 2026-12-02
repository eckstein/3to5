/**
 * Editor side of the Pledge form and Pledge counter blocks. Both render on
 * the server; the sidebar holds their settings. No build step needed.
 */
( function ( wp ) {
    'use strict';

    var el = wp.element.createElement;
    var __ = wp.i18n.__;
    var InspectorControls = wp.blockEditor.InspectorControls;
    var useBlockProps = wp.blockEditor.useBlockProps;
    var PanelBody = wp.components.PanelBody;
    var TextControl = wp.components.TextControl;
    var TextareaControl = wp.components.TextareaControl;
    var ServerSideRender = wp.serverSideRender;

    function preview( name, attributes ) {
        return el( 'div', { style: { pointerEvents: 'none' } },
            el( ServerSideRender, { block: name, attributes: attributes } )
        );
    }

    wp.blocks.registerBlockType( 'threetofive/pledge-form', {
        apiVersion: 3,
        title: __( 'Pledge form', '3to5' ),
        description: __( 'Lets voters pledge to sign the petition. Pledges appear under Pledges in the admin menu.', '3to5' ),
        icon: 'edit-page',
        category: 'widgets',
        keywords: [ 'pledge', 'petition', 'sign', 'form' ],
        edit: function ( props ) {
            var a = props.attributes;
            var set = props.setAttributes;
            return el( 'div', useBlockProps(),
                el( InspectorControls, {},
                    el( PanelBody, { title: __( 'Form text', '3to5' ) },
                        el( TextControl, {
                            label: __( 'Button text', '3to5' ),
                            value: a.buttonText,
                            onChange: function ( v ) { set( { buttonText: v } ); }
                        } ),
                        el( TextareaControl, {
                            label: __( 'Thank-you message', '3to5' ),
                            value: a.successMessage,
                            onChange: function ( v ) { set( { successMessage: v } ); }
                        } ),
                        el( TextareaControl, {
                            label: __( 'Privacy note', '3to5' ),
                            value: a.privacyNote,
                            onChange: function ( v ) { set( { privacyNote: v } ); }
                        } )
                    )
                ),
                preview( 'threetofive/pledge-form', a )
            );
        },
        save: function () {
            return null;
        }
    } );

    wp.blocks.registerBlockType( 'threetofive/pledge-count', {
        apiVersion: 3,
        title: __( 'Pledge counter', '3to5' ),
        description: __( 'Live count of pledges, with an optional progress bar.', '3to5' ),
        icon: 'groups',
        category: 'widgets',
        keywords: [ 'pledge', 'count', 'progress' ],
        edit: function ( props ) {
            var a = props.attributes;
            var set = props.setAttributes;
            function num( v ) {
                var n = parseInt( v, 10 );
                return isNaN( n ) || n < 0 ? 0 : n;
            }
            return el( 'div', useBlockProps(),
                el( InspectorControls, {},
                    el( PanelBody, { title: __( 'Counter', '3to5' ) },
                        el( TextControl, {
                            label: __( 'Text after the number', '3to5' ),
                            value: a.label,
                            onChange: function ( v ) { set( { label: v } ); }
                        } ),
                        el( TextControl, {
                            label: __( 'Goal (0 hides the progress bar)', '3to5' ),
                            type: 'number',
                            value: a.goal,
                            onChange: function ( v ) { set( { goal: num( v ) } ); }
                        } ),
                        el( TextControl, {
                            label: __( 'Hide until the count reaches', '3to5' ),
                            help: __( 'Visitors see nothing until then. You always see it here.', '3to5' ),
                            type: 'number',
                            value: a.minimum,
                            onChange: function ( v ) { set( { minimum: num( v ) } ); }
                        } ),
                        el( TextControl, {
                            label: __( 'Add pledges collected elsewhere', '3to5' ),
                            help: __( 'For pledges taken on paper or at events.', '3to5' ),
                            type: 'number',
                            value: a.extra,
                            onChange: function ( v ) { set( { extra: num( v ) } ); }
                        } )
                    )
                ),
                preview( 'threetofive/pledge-count', a )
            );
        },
        save: function () {
            return null;
        }
    } );
}( window.wp ) );
