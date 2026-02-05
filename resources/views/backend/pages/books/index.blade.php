@extends('backend.layout.app')
@section('title', 'Books | ' . Helper::getSettings('application_name') ?? 'Machine Tool Solution')
@section('content')


    <link href="{{ asset('assets/css/backend/custom.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/backend/class.css') }}" rel="stylesheet" />
    <style>
        .fa-trash {
            color: #c10000;
        }

        .currentverse,
        .currentverse p {
            padding: 0px;
            margin: 0px;
        }

        .menge {
            padding: 0px;
            margin: 0px;
        }

        .currentverse .row {
            padding: 0px;
            margin: 0px;
        }

        .hidden_for_verse {
            display: none;
        }
    </style>

    <div class="container-fluid px-4">
        <h4 class="mt-2">Verse List</h4>
        {{-- {{ $classarray }} --}}
        <div class="card my-2">
            <div class="card-body pb-0">
                <form method="" id="filter_form">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Select Language</label>
                                <select name="language" class="form-control" id="language">
                                    <option value="0" disabled>Select Language</option>
                                    @foreach ($languages as $lang)
                                        <option value="{{ $lang->lang }}"
                                            @if ($lang->lang != 'ro') disabled @endif
                                            @if ($lang->lang == 'ro') selected @endif>
                                            @if ($lang->lang == 'de')
                                                Germana
                                            @elseif($lang->lang == 'hu')
                                                Maghiară
                                            @elseif($lang->lang == 'ro')
                                                Română
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for="">Testament</label>
                                <select name="testament" class="form-control" style="padding: 10px;" id="testament">
                                    <option value="0" disabled>Select Testament</option>
                                    <option value="all" selected>All</option>
                                    <option value="old">Old</option>
                                    <option value="new">New</option>
                                </select>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Select Book</label>
                                <div class="btn btn-primary" id="bookModalOpen">Select Book</div>
                                {{-- <select name="book" class="form-control" id="book">
                                </select> --}}

                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Select Chapter</label>
                                <div class="btn btn-primary" id="chapterModalOpen">Select Chapter</div>
                                {{-- <select name="chapter" class="form-control" id="chapter">
                                    <option value="0" disabled selected>Select Chapter</option>
                                </select> --}}
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="">Select Verse</label>
                                <div class="btn btn-primary" id="verseModalOpen">Select Verse</div>
                                {{-- <select name="chapter" class="form-control" id="chapter">
                                    <option value="0" disabled selected>Select Chapter</option>
                                </select> --}}
                            </div>
                        </div>
                        <div class="col-md-2 d-none">
                            <label for="">Search</label>
                            <div class="form-group">
                                <div id="versefilterBtn" name="submit" class="form-control btn btn-primary"><i
                                        class="feather icon-file"></i> Search</div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div id="verselistshow" style="height: 75px;">

        </div>
        <div id="verselist">
            <div class="container text-center" id="loadingdata" style="visibility:hidden">
                <div class="row text-center">
                    <div class="col-md-12 text-center">
                        <img src="/loader.gif" style="width: 70px; height: auto;" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('backend.pages.books.modal')
    @push('footer')
        <script type="text/javascript">
            // $(document).on('paste', '.note-editable', function() {
            //     $('.note-editable').text('');
            //     $('.note-editable').html('');
            //     $('.common_class').show();
            //     let editng_verse_id = $('#editng_verse_id').val();
            //     $.ajax({
            //         url: '/admin/books/get-verse-from-editing',
            //         type: 'GET',
            //         dataType: 'json',
            //         data: {
            //             editng_verse_id: editng_verse_id,
            //         },
            //         success: function(data) {
            //             $('.note-editable').text('');
            //             $('.note-editable').html('');
            //             $('.note-editable').empty();
            //             $('.tinymceText').html(data.text);
            //             $('.note-editable').html(data.text);
            //             setTimeout(() => {
            //                 document.querySelectorAll(
            //                         "td.versetext p, .currentverse p, .note-editable p, li p, li div p, .note-handle p, .note-editing-area p, .note-codable p, textarea p, .tinymceText p"
            //                     )
            //                     .forEach(p => {
            //                         // Trim whitespace and &nbsp;
            //                         if (p.innerHTML.trim() === "" || p.innerHTML.trim() ===
            //                             "&nbsp;") {
            //                             p.remove();
            //                         }
            //                     });
            //             }, 100);
            //         },
            //         error: function(xhr) {
            //             console.error(xhr.responseText);
            //         }
            //     });
            // });
            setTimeout(() => {
                getBookaftreTestament();
            }, 500);

            function getBookaftreTestament() {
                $language = $('#language').find('option:selected').val();
                if (!$language || $language < 1) {
                    $.toast({
                        heading: 'Error',
                        text: 'Please select languade first',
                        position: 'top-center',
                        icon: 'error'
                    });
                } else {
                    $testament = $('#testament').find('option:selected').val();
                    $.ajax({
                        url: '/admin/books/get-book-by-lang-testament',
                        type: 'GET',
                        dataType: 'html',
                        data: {
                            language: $language,
                            testament: $testament,
                        },
                        success: function(data) {
                            //$('#bookmodalcontent').empty();
                            // $('#bookmodalcontent').html(data.html);
                            $('#bookmodalcontent').html(data);
                            console.log(data);

                        },
                        error: function(xhr) {
                            // console.error(xhr.responseText);
                            // console.error(xhr);
                            console.log(xhr);

                        }
                    });
                }
            }

            function removeByClassOrTag(html, classToRemove = null, tagToRemove = null) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');
                // Always remove bstart completely
                ['bstart', 'bend'].forEach(tag => {
                    doc.querySelectorAll(tag).forEach(el => el.remove());
                });
                // Remove by class
                if (classToRemove) {
                    doc.querySelectorAll('[class]').forEach(el => {
                        const classes = el.className.trim().split(/\s+/);
                        if (classes.includes('bracketclass')) {
                            el.remove();
                            return;
                        }
                        if (classes.includes(classToRemove)) {
                            const parent = el.parentNode;
                            while (el.firstChild) parent.insertBefore(el.firstChild, el);
                            parent.removeChild(el);
                        }
                    });
                }
                // Remove by tag
                if (tagToRemove) {
                    doc.querySelectorAll(tagToRemove).forEach(el => {
                        const parent = el.parentNode;
                        while (el.firstChild) parent.insertBefore(el.firstChild, el);
                        parent.removeChild(el);
                    });
                }
                return doc.body.innerHTML;
            }

            function getAllTagsFromString(htmlString) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(htmlString, 'text/html');
                const allElements = doc.body.querySelectorAll('*');
                const tags = [];
                allElements.forEach(el => {
                    tags.push(el.tagName.toLowerCase());
                });
                return tags;
            }
            $(document).on('change', '#language', function() {
                $language = $(this).find('option:selected').val();
                $.ajax({
                    url: '/admin/books/get-testament-by-language',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        language: $language
                    },
                    success: function(data) {
                        // $('#book').empty();
                        // $('#book').append(data.html);
                        $('#testament').empty();
                        $('#testament').append(data.ht);

                        // console.log('books=', data.books);
                        // console.log('Total=', data.Total);

                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });

            });
            $(document).on('change', '#testament', function() {
                getBookaftreTestament();
            });

            function selectChapter($book) {
                $.ajax({
                    url: '/admin/books/get-chapters-by-book',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        book: $book
                    },
                    success: function(data) {
                        $('#chaptermodalcontent').empty();
                        $('#chaptermodalcontent').html(data.html);
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }

            function selectVese($language, $testament, $book, $chapter) {
                $.ajax({
                    url: '/admin/books/get-verses-by-chapter',
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        lang: $language,
                        book_type: $testament,
                        book: $book,
                        chapter: $chapter
                    },
                    success: function(data) {
                        // $('#verseModalOpen').empty();
                        $('#versemodalcontent').html(data.html);
                        $('#verseModalOpen').trigger('click');
                    },
                    error: function(xhr) {
                        console.error(xhr.responseText);
                    }
                });
            }
            $(document).on('click', '#versefilterBtn', function() {
                // $('#loadingdata').css({
                //     'visibility': 'visible'
                // });
                $book = $('#bookModalOpen').text();
                $chapter = $('#chapterModalOpen').text();
                //$verse = $('#verseModalOpen').text();
                $verse = null;

                $language = $('#language').find('option:selected').val();
                $testament = $('#testament').find('option:selected').val();

                if (!$book || $book < 1 || !$chapter || $chapter < 1 || !$language || $language < 1 || !$testament) {
                    //alert('Select Book and chapter');
                    $.toast({
                        heading: 'Error',
                        text: 'Select Languade, Book and chapter',
                        position: 'top-center',
                        icon: 'error'
                    });
                } else {
                    //$('#verselist').empty();
                    $.ajax({
                        url: '/admin/books/get-verse-by-filter',
                        type: 'GET',
                        dataType: 'html',
                        data: {
                            book: $book,
                            chapter: $chapter,
                            verse: $verse,
                            language: $language,
                            testament: $testament,
                        },
                        success: function(data) {
                            // $('#loadingdata').css({
                            //     'visibility': 'hidden'
                            // });
                            $('#verselist').empty();
                            $('#verselist').html(data);
                            const windowWidth = window.innerWidth;
                            if (windowWidth < 992) {
                                $('#verselistshow').show();
                                window.location = "/admin/books#verselistshow";
                            } else {
                                $('#verselistshow').hide();
                            }

                            setTimeout(() => {
                                document.querySelectorAll(
                                        "td.versetext p, .currentverse p, .note-editable p, li p, li div p, .note-handle p, .note-editing-area p, .note-codable p, textarea p, .tinymceText p"
                                    )
                                    .forEach(p => {
                                        // Trim whitespace and &nbsp;
                                        if (p.innerHTML.trim() === "" || p.innerHTML.trim() ===
                                            "&nbsp;") {
                                            p.remove();
                                        }
                                    });
                            }, 100);

                        },
                        error: function(xhr) {
                            console.error(xhr.responseText);
                        }
                    });
                }
            });
            $(document).on('click', '.addVerseNoteBtn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-verseid');
                setTimeout(() => {
                    const rememberPass = $('.rememberpass');
                    const rememberCheck = $('.remember3');
                    if (rememberPass.length && rememberCheck.length) {
                        if (!rememberPass.val() || !rememberCheck.prop('checked')) {
                            if (localStorage.getItem("remember") === 'on') {
                                rememberCheck.prop('checked', true);
                                rememberPass.val(localStorage.getItem("rememberpass") || '');
                            }
                        }
                    }
                }, 500);

                $('#noteAddModal').find('#verse_id').val(id);
                $('#noteAddModal').modal('show');
            });
            $(document).on('click', '#addNoteFormBtn', function(e) {
                $('.passworderror').hide();
                e.preventDefault();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#noteAddModal .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#addNoteFormBtn').prop('disabled', true);
                    let form = document.getElementById('addNoteForm');
                    var formData = new FormData(form);
                    const checked = [];
                    document.querySelectorAll('input[name="verse[]"]:checked').forEach((checkbox) => {
                        checked.push(checkbox.value);
                    });
                    if (checked.length > 0) {
                        formData.append('verse_ids', JSON.stringify(checked));
                    }
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#addNoteForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#addNoteFormBtn').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            })
                            $('#noteAddModal').modal('hide');
                            document.querySelectorAll('input[type="checkbox"]:checked').forEach((
                                checkbox) => {
                                checkbox.checked = false;
                            });
                            $('#addNoteForm')[0].reset();
                            setTimeout(() => {
                                document.querySelectorAll(
                                        "td.versetext p, .currentverse p, .note-editable p, li p, li div p, .note-handle p, .note-editing-area p, .note-codable p, textarea p, .tinymceText p"
                                    )
                                    .forEach(p => {
                                        // Trim whitespace and &nbsp;
                                        if (p.innerHTML.trim() === "" || p.innerHTML.trim() ===
                                            "&nbsp;") {
                                            p.remove();
                                        }
                                    });
                            }, 100);
                        },
                        error: function(xhr) {
                            $('.passworderror').show();
                            $('.passworderror').text(xhr.responseJSON.passworderror);

                            $('#addNoteFormBtn').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#addNoteForm .server_side_error').empty();
                            $('#addNoteForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
            });
            $(document).on('click', '.editVerseBtn', function(e) {
                e.preventDefault();
                let href = $(this).attr('href');
                var verse_id = $(this).attr('data-id');
                var customButtons = customButtons || {};
                $.ajax({
                    url: '/admin/books/get-verse-class-by-id/' + verse_id,
                    type: "GET",
                    dataType: "html",
                    success: function(response) {
                        const parsed = JSON.parse(response);
                        const htmldata = parsed.htmldata;
                        const tagdata = parsed.tagdata;
                        //Remove class
                        htmldata.forEach((item, index) => {
                            const buttonName = 'insert' + item.class + 'Tag';
                            customButtons[buttonName] = function(context) {
                                var ui = $.summernote.ui;
                                const button = ui.button({
                                    className: 'common_class custom' + item.class,
                                    contents: `<span data-classortag="class" data-class="${item.class}" data-id="${item.id}">${item.class} <i style="color:#a30101;" class="fa fa-trash" aria-hidden="true"></i></span>`,
                                    click: function() {
                                        var classToRemove = $(this).find('span')
                                            .attr('data-class');
                                        var html = $('.note-editable').html();
                                        const cleaned = removeByClassOrTag(html,
                                            classToRemove, null);
                                        $('.note-editable').html(cleaned);
                                        $('#tinymceText').val(cleaned);
                                        $(this
                                        












                                        
                                    }
                                });
                                return button.render();
                            };
                        });
                        //Remove Tag
                        tagdata.forEach((item, index) => {
                            const buttonName = 'insert' + item.tag + 'Tag';
                            customButtons[buttonName] = function(context) {
                                var ui = $.summernote.ui;
                                const button = ui.button({
                                    className: 'common_class custom' + item.tag,
                                    contents: `<span data-classortag="tag" data-tag="${item.tag}" data-id="${item.id}"> < ${item.tag} > <i style="color:#a30101;" class="fa fa-trash" aria-hidden="true"></i></span>`,
                                    click: function() {
                                        var tagname = $(this).find('span').attr(
                                            'data-tag');
                                        var html = $('.note-editable').html();
                                        const cleaned = removeByClassOrTag(html,
                                            null, tagname);
                                        $('.note-editable').html(cleaned);
                                        $('#tinymceText').val(cleaned);
                                        $(this).hide();

                                    }
                                });
                                return button.render();
                            };
                        });
                        setTimeout(() => {
                            document.querySelectorAll(
                                    "td.versetext p, .currentverse p, .note-editable p, li p, li div p, .note-handle p, .note-editing-area p, .note-codable p, textarea p, .tinymceText p"
                                )
                                .forEach(p => {
                                    // Trim whitespace and &nbsp;
                                    if (p.innerHTML.trim() === "" || p.innerHTML.trim() ===
                                        "&nbsp;") {
                                        p.remove();
                                    }
                                });
                        }, 100);
                    }
                });


                $.ajax({
                    url: href,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#editVerseModal .modal-content').html(data);
                        $('#editVerseModal').modal('show');
                        setTimeout(() => {
                            const rememberPass = $('.rememberpass');
                            const rememberCheck = $('.remember3');
                            if (rememberPass.length && rememberCheck.length) {
                                if (!rememberPass.val() || !rememberCheck.prop('checked')) {
                                    if (localStorage.getItem("remember") === 'on') {
                                        rememberCheck.prop('checked', true);
                                        rememberPass.val(localStorage.getItem("rememberpass") ||
                                            '');
                                    }
                                }
                            }

                            function initSummerNote() {
                                $('.currentverse p').each(function() {
                                    if ($(this).text().trim() === '') {
                                        $(this).remove();
                                    }
                                });

                                customButtons.wrapWithClass = function(context) {
                                    var ui = $.summernote.ui;
                                    var count = 0;
                                    const button = ui.buttonGroup([
                                        ui.button({
                                            className: 'dropdown-toggle',
                                            contents: 'custom class <span class="caret"></span>',
                                            data: {
                                                toggle: 'dropdown'
                                            }
                                        }),
                                        ui.dropdown({
                                            items: <?php echo $classarray; ?>,
                                            click: function(e) {
                                                e.preventDefault();
                                                const className = $(e.target)
                                                    .text().trim();
                                                context.invoke('editor.focus');
                                                const selectedText = context
                                                    .invoke(
                                                        'editor.getSelectedText'
                                                    );
                                                if (!selectedText ||
                                                    selectedText.trim()
                                                    .length === 0) {
                                                    alert(
                                                        'Please select some text to wrap.'
                                                    );
                                                    return;
                                                }



                                                let classList =
                                                    <?php echo json_encode($list); ?>;
                                                let result = classList.find(
                                                    item => item
                                                    .class_name ===
                                                    className);
                                                //const span = result.before_bracket?`<span class="${className}"> <bstart>${result.before_bracket??''}</bstart>${selectedText}<bend>${result.after_bracket??''}</bend></span>`:`<span class="${className}">${selectedText}</span>`;
                                                const span =
                                                    `<span class="${className}">${selectedText}</span>`;
                                                context.invoke(
                                                    'editor.pasteHTML', span
                                                );
                                                console.log('added=',
                                                    className);
                                                $('.custom' + className).show();

                                                // Dynamically add new remove class button start
                                                const buttonName = 'insert' +
                                                    className + 'Tag';
                                                if (!customButtons[
                                                        buttonName]) {
                                                    customButtons[buttonName] =
                                                        function(context) {
                                                            var ui = $
                                                                .summernote.ui;
                                                            return ui.button({
                                                                className: 'common_class custom' +
                                                                    className,
                                                                contents: `<span data-classortag="class" data-class="${className}">${className} <i style="color:#a30101;" class="fa fa-trash" aria-hidden="true"></i></span>`,
                                                                click: function() {
                                                                    var classToRemove =
                                                                        $(
                                                                            this
                                                                        )
                                                                        .find(
                                                                            'span'
                                                                        )
                                                                        .attr(
                                                                            'data-class'
                                                                        );
                                                                    var html =
                                                                        $(
                                                                            '.note-editable'
                                                                        )
                                                                        .html();
                                                                    const
                                                                        cleaned =
                                                                        removeByClassOrTag(
                                                                            html,
                                                                            classToRemove,
                                                                            null
                                                                        );
                                                                    $('.note-editable')
                                                                        .html(
                                                                            cleaned
                                                                        );
                                                                    $('#tinymceText')
                                                                        .val(
                                                                            cleaned
                                                                        );
                                                                    $(this)
                                                                        .hide();
                                                                }
                                                            }).render();
                                                        };
                                                    //console.log(className);

                                                    setTimeout(() => {
                                                        //console.log(className);
                                                        const
                                                            currentHTML =
                                                            $(
                                                                '.tinymceText'
                                                            )
                                                            .summernote(
                                                                'code');
                                                        $('.tinymceText')
                                                            .summernote(
                                                                'destroy'
                                                            );

                                                        var clearButton =
                                                            function(
                                                                context
                                                            ) {
                                                                var ui =
                                                                    $
                                                                    .summernote
                                                                    .ui;
                                                                return ui
                                                                    .button({
                                                                        contents: '<i class="note-icon-eraser"/>',
                                                                        tooltip: 'Clear All',
                                                                        click: function() {
                                                                            context
                                                                                .invoke(
                                                                                    'code',
                                                                                    ''
                                                                                );
                                                                        }
                                                                    })
                                                                    .render();
                                                            };

                                                        $('.tinymceText')
                                                            .summernote({
                                                                height: 300,
                                                                readonly: true,
                                                                toolbar: [
                                                                    ['custom',
                                                                        Object
                                                                        .keys(
                                                                            customButtons
                                                                        )
                                                                    ],
                                                                    ['view',
                                                                        [
                                                                            'codeview'
                                                                        ]
                                                                    ],
                                                                    ['actions',
                                                                        [
                                                                            'clearAll'
                                                                        ]
                                                                    ],
                                                                ],
                                                                callbacks: {
                                                                    onInit: function() {
                                                                        // Clean when Summernote loads
                                                                        let content =
                                                                            $(
                                                                                '.tinymceText'
                                                                            )
                                                                            .summernote(
                                                                                'code'
                                                                            );
                                                                        content
                                                                            =
                                                                            content
                                                                            .replace(
                                                                                /<p[^>]*>(\s|&nbsp;)*<\/p>/gi,
                                                                                ''
                                                                            );
                                                                        $('.tinymceText')
                                                                            .summernote(
                                                                                'code',
                                                                                content
                                                                            );
                                                                    }
                                                                },
                                                                //buttons: customButtons,
                                                                buttons: Object
                                                                    .assign({},
                                                                        customButtons, {
                                                                            clearAll: clearButton
                                                                        }
                                                                    ),
                                                                code: currentHTML
                                                            });
                                                        $('.note-custom')
                                                            .find(
                                                                '.common_class'
                                                            )
                                                            .hide();
                                                        const
                                                            classes = [
                                                                ...
                                                                currentHTML
                                                                .matchAll(
                                                                    /class\s*=\s*["']([^"']+)["']/g
                                                                )
                                                            ]
                                                            .flatMap(
                                                                match =>
                                                                match[1]
                                                                .split(
                                                                    /\s+/
                                                                ));
                                                        classes.forEach(
                                                            className => {
                                                                $('.custom' +
                                                                        className
                                                                    )
                                                                    .first()
                                                                    .show();
                                                            });
                                                        const alltags =
                                                            getAllTagsFromString(
                                                                currentHTML
                                                            );
                                                        alltags.forEach(
                                                            tag => {
                                                                $('.custom' +
                                                                        tag
                                                                    )
                                                                    .first()
                                                                    .show();
                                                            });
                                                    }, 500);
                                                }
                                            }
                                        })
                                    ]);
                                    return button.render();
                                };
                                var clearButton = function(context) {
                                    var ui = $.summernote.ui;
                                    return ui.button({
                                        contents: '<i class="note-icon-eraser"/>',
                                        tooltip: 'Clear All',
                                        click: function() {
                                            context.invoke('code', '');
                                        }
                                    }).render();
                                };


                                $('.tinymceText').summernote({
                                    height: 300,
                                    readonly: true,
                                    toolbar: [
                                        ['custom', Object.keys(customButtons)],
                                        ['view', ['codeview']],
                                        ['actions', ['clearAll']],
                                    ],
                                    callbacks: {
                                        onKeydown: function(e) {
                                            // --- ENTER inserts <br> inside same <p> ---
                                            if (e.key === 'Enter') {
                                                e.preventDefault();

                                                const selection = window.getSelection();
                                                if (!selection.rangeCount) return;

                                                const range = selection.getRangeAt(0);
                                                const br = document.createElement('br');
                                                range.insertNode(br);

                                                // Move cursor after <br>
                                                range.setStartAfter(br);
                                                range.setEndAfter(br);
                                                selection.removeAllRanges();
                                                selection.addRange(range);
                                            }
                                        },
                                        onInit: function() {
                                            // --- Clean empty <p> but keep main wrapper ---
                                            let content = $('.tinymceText').summernote(
                                                'code');

                                            // Remove only empty paragraphs, not all
                                            content = content.replace(
                                                /<p[^>]*>(\s|&nbsp;)*<\/p>/gi, '');

                                            // Ensure content is wrapped in one <p> if not already
                                            if (!/^<p[^>]*>[\s\S]*<\/p>$/.test(content
                                                    .trim())) {
                                                content = `<p>${content}</p>`;
                                            }

                                            $('.tinymceText').summernote('code',
                                                content);

                                        }

                                    },
                                    // buttons: customButtons,
                                    buttons: Object.assign({}, customButtons, {
                                        clearAll: clearButton
                                    }),
                                });
                            }
                            initSummerNote();
                        }, 100);
                    }
                });
            });
            $(document).on('click', '#updateVerseFormBtn', function(e) {
                e.preventDefault();
                $('.tinymceText').each(function() {
                    const html = $(this).next('.note-editor').find('.note-editable').html();
                    $(this).val(html); // Sync editor HTML (with <br>) to textarea
                });
                $('.passworderror').hide();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#editVerseForm .' + $(this).attr('data-check-area'));
                }

                if (go_next_step == true) {
                    $('#updateVerseFormBtn').prop('disabled', true);
                    let form = document.getElementById('editVerseForm');
                    var formData = new FormData(form);
                    if ($(this).closest(form).find('.remember3').is(':checked')) {
                        localStorage.setItem("remember", $(this).closest(form).find('.remember3').val());
                        localStorage.setItem("rememberpass", $(this).closest(form).find('.rememberpass').val());
                    } else {
                        $(this).closest(form).find('.rememberpass').val(null);
                        $(this).closest(form).find('.remember').val(false);
                    }
                    // console.log('rememberpass=', $(this).closest(form).find('.remember3').is(':checked'));
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#editVerseForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#updateVerseFormBtn').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            });
                            $('#editVerseModal').modal('hide');
                            $('#editVerseForm')[0].reset();
                            setTimeout(() => {
                                document.querySelectorAll(
                                        "td.versetext p, .currentverse p, .note-editable p, li p, li div p, .note-handle p, .note-editing-area p, .note-codable p, textarea p, .tinymceText p"
                                    )
                                    .forEach(p => {
                                        // Trim whitespace and &nbsp;
                                        if (p.innerHTML.trim() === "" || p.innerHTML.trim() ===
                                            "&nbsp;") {
                                            p.remove();
                                        }
                                    });
                            }, 100);
                            setTimeout(function() {
                                $('#versefilterBtn').trigger('click');
                                // console.log('clicked..');
                                $('#bookModalOpen').trigger('click');
                            }, 500);


                        },
                        error: function(xhr) {
                            $('.passworderror').show();
                            $('.passworderror').text(xhr.responseJSON.passworderror);
                            $('#updateVerseFormBtn').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#editVerseForm .server_side_error').empty();
                            if (errorMessage) {
                                $('#editVerseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + errorMessage +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            } else {
                                $('#editVerseForm .server_side_error').html(
                                    '<div class="alert alert-danger" role="alert">' + xhr.responseJSON
                                    .message +
                                    '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                                );
                            }
                        },
                    })


                }

            });
            $(document).on('click', '.uploadAudioBtn', function(e) {
                e.preventDefault();
                let id = $(this).attr('data-verseid');
                $('#uploadAudioModal').find('#verse_id').val(id);
                $('#uploadAudioModal').modal('show');
            });
            $(document).on('click', '#uploadAudioBtnSubmit', function(e) {
                e.preventDefault();
                $('.passworderror').hide();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#uploadAudioForm .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#uploadAudioBtnSubmit').prop('disabled', true);
                    let form = document.getElementById('uploadAudioForm');
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#uploadAudioForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#uploadAudioBtnSubmit').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            });
                            $('#uploadAudioModal').modal('hide');
                            $('#uploadAudioForm')[0].reset();
                            setTimeout(() => {
                                document.querySelectorAll(
                                        "td.versetext p, .currentverse p, .note-editable p, li p, li div p, .note-handle p, .note-editing-area p, .note-codable p, textarea p, .tinymceText p, .tinymceText p"
                                    )
                                    .forEach(p => {
                                        // Trim whitespace and &nbsp;
                                        if (p.innerHTML.trim() === "" || p.innerHTML.trim() ===
                                            "&nbsp;") {
                                            p.remove();
                                        }
                                    });
                            }, 100);
                        },
                        error: function(xhr) {
                            $('.passworderror').show();
                            $('.passworderror').text(xhr.responseJSON.passworderror);

                            $('#uploadAudioBtnSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#uploadAudioForm .server_side_error').empty();
                            $('#uploadAudioForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
            });
            $(document).on('click', '.translateVerseBtn', function(e) {
                e.preventDefault();
                let href = $(this).attr('href');
                $.ajax({
                    url: href,
                    type: "GET",
                    dataType: "html",
                    success: function(data) {
                        $('#translateVerseModal .modal-content').html(data);
                        $('#translateVerseModal').modal('show');
                        setTimeout(() => {
                            document.querySelectorAll(
                                    "td.versetext p, .currentverse p, .note-editable p, li p, li div p, .note-handle p, .note-editing-area p, .note-codable p, textarea p, .tinymceText p"
                                )
                                .forEach(p => {
                                    // Trim whitespace and &nbsp;
                                    if (p.innerHTML.trim() === "" || p.innerHTML.trim() ===
                                        "&nbsp;") {
                                        p.remove();
                                    }
                                });
                        }, 100);
                        setTimeout(() => {
                            function initSummerNote() {
                                $('.tinymceText').summernote({
                                    height: 200,
                                    callbacks: {
                                        onInit: function() {
                                            // Clean when Summernote loads
                                            let content = $('.tinymceText').summernote(
                                                'code');
                                            content = content.replace(
                                                /<p[^>]*>(\s|&nbsp;)*<\/p>/gi, '');
                                            $('.tinymceText').summernote('code',
                                                content);
                                        }
                                    },
                                });
                            }
                            initSummerNote();
                        }, 500);
                    }
                })
            });
            $(document).on('click', '#translateVerseSubmit', function(e) {
                e.preventDefault();
                $('.passworderror').hide();
                let go_next_step = true;
                if ($(this).attr('data-check-area') && $(this).attr('data-check-area').trim() !== '') {
                    go_next_step = check_validation_Form('#translateVerseForm .' + $(this).attr('data-check-area'));
                }
                if (go_next_step == true) {
                    $('#translateVerseSubmit').prop('disabled', true);
                    let form = document.getElementById('translateVerseForm');
                    var formData = new FormData(form);
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        url: $('#translateVerseForm').attr('action'),
                        type: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            $('#translateVerseSubmit').prop('disabled', false);
                            $.toast({
                                heading: 'Success',
                                text: response.message,
                                position: 'top-center',
                                icon: 'success'
                            });
                            $('#translateVerseModal').modal('hide');
                            $('#translateVerseForm')[0].reset();
                        },
                        error: function(xhr) {
                            $('.passworderror').show();
                            $('.passworderror').text(xhr.responseJSON.passworderror);
                            $('#translateVerseSubmit').prop('disabled', false);
                            let errorMessage = '';
                            $.each(xhr.responseJSON.errors, function(key, value) {
                                errorMessage += ('' + value + '<br>');
                            });
                            $('#translateVerseForm .server_side_error').empty();
                            $('#translateVerseForm .server_side_error').html(
                                '<div class="alert alert-danger" role="alert">' + errorMessage +
                                '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>'
                            );
                        },
                    })
                }
            });
            $(document).on('click', '.btn-codeview', function(e) {
                e.preventDefault();
                $('.note-codable').attr('readonly', true);
            });
            $(document).on('click', '#bookModalOpen', function(e) {
                e.preventDefault();
                $('#bookmodal').modal('show');
            });
            $(document).on('click', '.singleBookGet', function(e) {
                e.preventDefault();
                $('#bookModalOpen').text($(this).attr('data-book'));
                $('#bookmodal').modal('hide');
                selectChapter($(this).attr('data-book'));
                $('#chapterModalOpen').trigger('click');
                // if (!isNaN(Number($('#chapterModalOpen').text()))) {
                //     $('#versefilterBtn').trigger('click');
                // }
                $('#chapterModalOpen').text('Select Chapter');
                $('#verseModalOpen').text('Select Verse');
                $('#versefilterBtn').trigger('click');
            });
            $(document).on('click', '#chapterModalOpen', function(e) {
                e.preventDefault();
                $('#chapterModal').modal('show');
            });
            $(document).on('click', '#verseModalOpen', function(e) {
                e.preventDefault();
                $('#verseModal').modal('show');
            });
            $(document).on('click', '.singleChapterGet', function(e) {
                e.preventDefault();
                $('#chapterModalOpen').text($(this).attr('data-chapter'));
                $('#chapterModal').modal('hide');


                $language = $('#language').find('option:selected').val();
                $testament = $('#testament').find('option:selected').val();
                $book = $('#bookModalOpen').text();
                $chapter = $(this).attr('data-chapter');
                $('#verseModalOpen').text('Select Verse');
                $('#versefilterBtn').trigger('click');
                selectVese($language, $testament, $book, $chapter);



            });
            $(document).on('click', '.singleVerseGet', function(e) {
                e.preventDefault();
                $(this).closest('.verseModalopened').modal('hide');
                $('#verseModalOpen').text($(this).attr('data-verse'));
                $('#verseModal').modal('hide');
                $('.verseModalopened').modal('hide');
                let id = $(this).attr('data-verse');
                $('.editVerseBtn' + id).trigger('click');
            });
            $(document).on('click', '.note-actions', function(e) {
                e.preventDefault();
                $('.common_class').hide();
            });
        </script>
    @endpush
@endsection
