
(function() {
    tinymce.PluginManager.add('expand_button', function(editor) {

        editor.addButton('expand_button', {
            title: 'Insert/edit button',
            icon: 'dashicon dashicons-button',

            onclick: function() {

                var link = editor.dom.getParent(
                    editor.selection.getNode(), 'a[href]'
                );

                var selectedText = editor.selection.getContent({
                    format: 'text'
                });

                editor.windowManager.open({
                    title: link ? 'Edit Button' : 'Insert Button',

                    body: [
                        {
                            type: 'textbox',
                            name: 'text',
                            label: 'Button text',
                            value: link ? link.textContent : selectedText
                        },
                        {
                            type: 'textbox',
                            name: 'url',
                            label: 'URL',
                            value: link ? link.getAttribute('href') : ''
                        },
                        {
                            type: 'listbox',
                            name: 'colour',
                            label: 'Colour',
                            values: [
                                { text: 'Green', value: 'green' },
                                { text: 'White', value: 'white' }
                            ],
                            value: link && editor.dom.hasClass(
                                link, 'button-white'
                            ) ? 'white' : 'green'
                        },
                        {
                            type: 'listbox',
                            name: 'style',
                            label: 'Style',
                            values: [
                                { text: 'Solid', value: 'solid' },
                                { text: 'Border', value: 'border' }
                            ],
                            value: link && editor.dom.hasClass(
                                link, 'button-border'
                            ) ? 'border' : 'solid'
                        },
                        {
                            type: 'checkbox',
                            name: 'newTab',
                            label: 'Open in a new tab',
                            checked: !!link && link.target === '_blank'
                        },
                        {
                            type: 'checkbox',
                            name: 'download',
                            label: 'Download file',
                            checked: !!link && link.hasAttribute('download')
                        }
                    ],

                    onsubmit: function(e) {

                        var url = e.data.url.trim();
                        
                        // Convert internal URLs to relative URLs.
                        try {
                            var parsedUrl = new URL(url, window.location.origin);
                        
                            if (parsedUrl.hostname === window.location.hostname &&
                                /^https?:$/.test(parsedUrl.protocol)) {
                                url = parsedUrl.pathname +
                                      parsedUrl.search +
                                      parsedUrl.hash;
                            }
                        } catch (error) {
                            // Keep the original URL.
                        }
                        var text = e.data.text.trim();
                        var download = !!e.data.download;
                        var newTab = !!e.data.newTab && !download;

                        var colour = e.data.colour === 'white'
                            ? 'white' : 'green';

                        var style = e.data.style === 'border'
                            ? 'border' : 'solid';

                        if (!url || !text) {
                            e.preventDefault();
                            editor.windowManager.alert(
                                'Please enter button text and a URL.'
                            );
                            return;
                        }

                        // Prevent unsafe URLs.
                        if (/^(javascript|data|vbscript):/i.test(
                            url.replace(/[\s\x00-\x1F]/g, '')
                        )) {
                            e.preventDefault();
                            editor.windowManager.alert(
                                'Please enter a valid URL.'
                            );
                            return;
                        }

                        editor.undoManager.transact(function() {

                            var isNew = !link;

                            if (isNew) {
                                link = editor.dom.create('a');
                            }

                            editor.dom.setAttrib(link, 'href', url);

                            // Remove existing button variations.
                            [
                                'button-green',
                                'button-white',
                                'button-solid',
                                'button-border'
                            ].forEach(function(className) {
                                editor.dom.removeClass(link, className);
                            });

                            // Apply button classes.
                            editor.dom.addClass(link, 'content-button');
                            editor.dom.addClass(link, 'button-' + colour);
                            editor.dom.addClass(link, 'button-' + style);

                            if (link.textContent !== text) {
                                link.textContent = text;
                            }

                            // Open in a new tab.
                            editor.dom.setAttrib(
                                link, 'target',
                                newTab ? '_blank' : null
                            );

                            // Download file.
                            if (download) {
                                link.setAttribute('download', '');
                            } else {
                                link.removeAttribute('download');
                            }

                            // Manage link security attributes.
                            var rel = (link.getAttribute('rel') || '')
                                .split(/\s+/)
                                .filter(Boolean)
                                .filter(function(value) {
                                    return value !== 'noopener' &&
                                           value !== 'noreferrer';
                                });

                            if (newTab) {
                                rel.push('noopener', 'noreferrer');
                            }

                            editor.dom.setAttrib(
                                link, 'rel', rel.join(' ') || null
                            );

                            // Insert the new button.
                            if (isNew) {
                                editor.insertContent(link.outerHTML);
                            }

                        });

                        editor.nodeChanged();
                    }
                });
            },

            onPostRender: function() {

                var button = this;

                editor.on('NodeChange', function() {

                    var link = editor.dom.getParent(
                        editor.selection.getNode(), 'a[href]'
                    );

                    button.active(
                        !!link && editor.dom.hasClass(
                            link, 'content-button'
                        )
                    );

                });
            }
        });

    });
})();
