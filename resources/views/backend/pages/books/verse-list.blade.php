@if (count($books) > 0)
    <div class="card">
        <div class="card-header">
            <div class="row ">
                <div class="col-12 d-flex justify-content-between">
                    <div class="d-flex align-items-center">
                        <h5 class="m-0">Verses List</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body table-responsive verselisttable">
            @if (count($books) > 0)
                <table class="table table-bordered" id="verseTable" width="100%">
                    <thead>
                        <tr>
                            <th width="5%"></th>
                            @if (Helper::hasRight('note.create'))
                                <th width="5%"></th>
                            @endif
                            <th width="5%"></th>
                            <th width="70%"></th>
                            <th width="15%"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $book)
                            <tr class="single_row">
                                <td>{{ $book->verse }}</td>
                                @if (Helper::hasRight('note.create'))
                                    <td><input type="checkbox" name="verse[]" class="dynamiccheckbox"
                                            value="{{ $book->verse }}">
                                @endif
                                </td>
                                <td class="versetext">
                                    @if ($book->lang == 'de')
                                        Germana
                                    @elseif($book->lang == 'hu')
                                        Maghiară
                                    @elseif($book->lang == 'ro')
                                        Română
                                    @endif
                                </td>
                                <td class="versetext">{!! $book->text !!}</td>
                                <td>
                                    <ul class="commenticon">
                                        @if (Helper::hasRight('note.create'))
                                            <li>
                                                <a href="" title="Where a note."
                                                    data-verseid="{{ $book->id }}" class="addVerseNoteBtn">
                                                    <i style="font-size: 25px; margin-right: 10px;"
                                                        class="fa fa-comment" aria-hidden="true"></i>
                                                </a>
                                            </li>
                                        @endif

                                        <li>
                                            <a href="{{ route('admin.edit.verse', $book->id) }}" title="Edit verse"
                                                data-id="{{ $book->id }}"
                                                class="editVerseBtn editVerseBtn{{ $book->verse }}">
                                                <i title="Change the verse." style="font-size: 25px; margin-right:10px;"
                                                    class="fa fa-pencil-square" aria-hidden="true"></i>
                                            </a>
                                        </li>
                                        {{-- 
                                <li>
                                    <a href="{{ route('admin.translate.verse', $book->id )}}" title="Translate verse"  class="translateVerseBtn">
                                        <i class="fa fa-book" style="font-size: 23px;" aria-hidden="true"></i>
                                    </a>
                                </li> --}}

                                        {{-- <li>
                                    <a href="" data-verseid="{{ $book->id }}" title="Upload Audio"  class="uploadAudioBtn">
                                        <i class="fa fa-volume-up" aria-hidden="true"></i>
                                    </a>
                                </li> --}}

                                    </ul>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
        @if (count($books) > 0)
            <div class="verselistparagraph">
                <ul style="list-style-type: none; padding: 0;">
                    @foreach ($books as $book)
                        <li style="    margin-bottom: 15px;background: #d3d3d32b;padding: 5px;">
                            <div style="float: left; margin-right: 10px; font-weight: 700;">{{ $book->verse }}. </div>
                            <div>{!! $book->text !!}</div>
                            <ul class="commenticon2">
                                <li>
                                    <a href="{{ route('admin.edit.verse', $book->id) }}" title="Edit verse"
                                        data-id="{{ $book->id }}" class="editVerseBtn">
                                        <i title="Change the verse."
                                            style="font-size: 20px; margin-right:8px;background: #a7a7a74a;padding: 5px 6px;"
                                            class="fa fa-pencil-square" aria-hidden="true"></i>
                                    </a>
                                </li>

                                @if (Helper::hasRight('translate.view'))
                                    <li>
                                        <a href="{{ route('admin.translate.verse', $book->id) }}"
                                            title="Translate verse" class="translateVerseBtn">
                                            <i class="fa fa-book"
                                                style="font-size: 18px;background: #a7a7a74a; padding: 5px 6px;"
                                                aria-hidden="true"></i>
                                        </a>
                                    </li>
                                @endif


                            </ul>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <h4>Not found.</h4>
        @endif


    </div>

@endif
