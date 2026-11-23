@extends('layouts.app')

@section('content')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght=300;400;500;600;700;800&family=Source+Code+Pro:wght@400;600&display=swap" rel="stylesheet">

    <style>
        .sl-root {
            font-family: 'Inter', sans-serif;
        }

        .sl-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .sl-title {
            font-size: 26px;
            font-weight: 700;
            color: #16143a;
            letter-spacing: -0.5px;
        }

        .sl-card {
            background: #fff;
            border: 1px solid #ebe8f8;
            border-radius: 16px;
            box-shadow: 0 2px 8px rgba(83, 74, 183, .07);
            padding: 28px;
            margin-bottom: 24px;
        }

        /* Form Layout Stylings */
        .sl-form-group {
            margin-bottom: 22px;
        }

        .sl-form-group label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #9d99c4;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 8px;
        }

        .sl-form-control, .sl-form-select {
            background: #fff;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            padding: 10px 14px;
            font-size: 14px;
            color: #16143a;
            width: 100%;
            transition: all .15s;
        }

        .sl-form-control:focus, .sl-form-select:focus {
            outline: none;
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, 0.15);
        }

        /* Parameter Tokens Bar */
        #parameter-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            background: #faf9ff;
            border: 1px dashed #dcd8f3;
            border-radius: 12px;
            padding: 14px;
        }

        .param-btn {
            position: relative;
            padding: 6px 14px;
            border-radius: 8px;
            background-color: #e8e6f8;
            color: #4338ca;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            border: 1px solid #dbd6f5;
        }

        .param-btn:hover {
            background-color: #dcd8f3;
            border-color: #c4bdf0;
            transform: translateY(-1px);
        }

        .param-btn.user-input {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        .param-btn.user-input:hover {
            background-color: #fca5a5;
            border-color: #f87171;
        }

        /* Badge Counter on Tokens */
        .param-counter {
            position: absolute;
            top: -6px;
            right: -6px;
            background-color: #534ab7;
            color: white;
            font-size: 10px;
            font-weight: 700;
            width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
            transition: transform 0.2s, opacity 0.2s;
            transform: scale(0.2);
            opacity: 0;
        }

        .param-counter.visible {
            transform: scale(1);
            opacity: 1;
        }

        .helper-text {
            margin-top: 8px;
            font-size: 12.5px;
            color: #9d99c4;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Live Prompt Editor Workspace */
        #prompt-editor {
            min-height: 12rem;
            width: 100%;
            padding: 14px 16px;
            background: #fff;
            border: 1.5px solid #e2dff5;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 14.5px;
            line-height: 1.7;
            color: #16143a;
            cursor: text;
            transition: all .15s;
        }

        #prompt-editor:focus {
            outline: none;
            border-color: #534ab7;
            box-shadow: 0 0 0 3px rgba(83, 74, 183, 0.15);
        }

        #prompt-editor:empty:before {
            content: '{{__('placeholder prompt')}}';
            color: #ccc8e8;
            font-style: italic;
            pointer-events: none;
        }

        /* Inside Editor Badge Styles */
        .param-tag {
            display: inline-block;
            background-color: #e8e6f8;
            color: #4338ca;
            border: 1px solid #dbd6f5;
            border-radius: 5px;
            padding: 1px 6px;
            font-weight: 700;
            font-size: 13px;
            margin: 0 3px;
            user-select: none;
        }

        .param-tag.user-input {
            background-color: #fee2e2;
            color: #991b1b;
            border-color: #fecaca;
        }

        /* Laravel Error Alerts */
        .sl-alert-danger {
            background: #fff5f5;
            color: #e11d48;
            border: 1px solid #ffe4e6;
            border-radius: 10px;
            padding: 14px 18px;
            font-size: 14px;
            margin-bottom: 20px;
        }

        /* Form Submissions Buttons */
        .sl-btn-save {
            background: #534ab7;
            color: #fff;
            border: none;
            border-radius: 9px;
            padding: 10px 24px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
        }

        .sl-btn-save:hover {
            background: #4138a3;
        }

        .sl-btn-cancel {
            background: transparent;
            color: #9d99c4;
            border: 1.5px solid #e2dff5;
            border-radius: 9px;
            padding: 9px 24px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all .15s;
        }

        .sl-btn-cancel:hover {
            background: #faf9ff;
            color: #6b68a8;
            border-color: #dcd8f3;
        }

        /* Custom Validation Dialog Modal */
        #custom-alert-modal {
            position: fixed;
            inset: 0;
            background-color: rgba(22, 20, 58, 0.4);
            backdrop-filter: blur(4px);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1050;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        #custom-alert-modal.visible {
            opacity: 1;
            visibility: visible;
        }

        #alert-box {
            background-color: white;
            padding: 26px;
            border-radius: 16px;
            box-shadow: 0 20px 25px -5px rgba(22, 20, 58, 0.15);
            width: 90%;
            max-width: 460px;
            transition: transform 0.25s ease;
            transform: scale(0.92);
            border: 1px solid #ebe8f8;
        }

        #custom-alert-modal.visible #alert-box {
            transform: scale(1);
        }

        #alert-content {
            display: flex;
            align-items: flex-start;
            gap: 16px;
        }

        #alert-icon {
            flex-shrink: 0;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #alert-text h3 {
            margin: 0 0 6px 0;
            font-size: 18px;
            font-weight: 700;
            color: #16143a;
        }

        #alert-message {
            font-size: 14px;
            color: #6b68a8;
            line-height: 1.6;
        }

        #alert-message code {
            font-family: 'Source Code Pro', monospace;
            background-color: #f4f3fa;
            color: #e11d48;
            padding: 2px 6px;
            border-radius: 4px;
            font-weight: 600;
        }

        #alert-message ul {
            padding-left: 20px;
            margin-top: 8px;
            margin-bottom: 0;
        }

        #alert-actions {
            margin-top: 24px;
            display: flex;
            justify-content: flex-end;
        }

        #alert-close-btn {
            border: none;
            color: #fff;
            border-radius: 8px;
            padding: 8px 20px;
            font-size: 13.5px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
    </style>

    <div class="sl-root">
        <div class="sl-header">
            <div class="sl-title">{{ __('edit profile prompt') }}</div>
        </div>

        <div class="sl-card">
            <form action="{{ route('asesor.chatconfiguration.update', $prompt->id) }}" method="post" id="prompt-form">
                @csrf
                @method('PUT')

                @if ($errors->any())
                    <div class="sl-alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="sl-form-group">
                    <label>{{ __('profile name') }}</label>
                    {!! Form::text('nameProfile', $prompt->nameProfile, ['class' => 'sl-form-control', 'autofocus' => true, 'placeholder' => 'Masukkan nama profil...']) !!}
                </div>

                <div id="soal"></div>

                <div class="sl-form-group">
                    <label>{{ __('model ai') }}</label>
                    <select class="sl-form-select" name="model" id="model">
                        <option value="">None</option>
                        @foreach($getModels as $model)
                            <option value="{{ $model['name'] }}" @if($prompt->modelAI == $model['name']) selected @endif>
                                {{ $model['name'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="sl-form-group">
                    <label>{{ __('required parameter') }}</label>
                    <div id="parameter-container">
                        <button class="param-btn" type="button">@{{soal_bacaan}}<span class="param-counter"></span></button>
                        <button class="param-btn" type="button">@{{claim}}<span class="param-counter"></span></button>
                        <button class="param-btn" type="button">@{{grounds}}<span class="param-counter"></span></button>
                        <button class="param-btn" type="button">@{{warrants}}<span class="param-counter"></span></button>
                        <button class="param-btn" type="button">@{{wrongGrounds1}}<span class="param-counter"></span></button>
                        <button class="param-btn" type="button">@{{wrongGrounds2}}<span class="param-counter"></span></button>
                        <button class="param-btn" type="button">@{{wrongWarrants1}}<span class="param-counter"></span></button>
                        <button class="param-btn" type="button">@{{wrongWarrants2}}<span class="param-counter"></span></button>
                        <button class="param-btn user-input" type="button">@{{userInput}}<span class="param-counter"></span></button>
                    </div>
                    <p class="helper-text">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg>
                        {{__('helper text')}}
                    </p>
                </div>

                <div class="sl-form-group">
                    <label for="prompt-editor">{{__('template prompt')}}</label>
                    <div id="prompt-editor" contenteditable="true">
                        @php
                            $promptContent = $prompt->prompt ?? '';
                            $parts = preg_split('/(@\{\{[a-zA-Z0-9_]+\}\})/', $promptContent, -1, PREG_SPLIT_DELIM_CAPTURE);
                        @endphp

                        @foreach($parts as $part)
                            @if (preg_match('/^@\{\{.*\}\}$/', $part))
                                @php
                                    $class = 'param-tag';
                                    if ($part === '@{{userInput}}') { $class .= ' user-input'; }
                                @endphp
                                <span class="{{ $class }}" contenteditable="false">{{ $part }}</span>
                            @else
                                {!! nl2br(e($part)) !!}
                            @endif
                        @endforeach
                    </div>
                    <input type="hidden" name="prompt" id="prompt-value">
                </div>

                <div style="display: flex; gap: 12px; margin-top: 28px;">
                    <button class="sl-btn-save" type="submit">{{ __('save') }}</button>
                    <a href="{{ route('asesor.chatconfiguration.index') }}" class="sl-btn-cancel">{{ __('cancel') }}</a>
                </div>
            </form>
        </div>
    </div>

    {{-- VALIDATION MODAL ALERTS --}}
    <div id="custom-alert-modal">
        <div id="alert-box">
            <div id="alert-content">
                <div id="alert-icon"></div>
                <div id="alert-text">
                    <h3 id="alert-title"></h3>
                    <div id="alert-message"></div>
                </div>
            </div>
            <div id="alert-actions">
                <button id="alert-close-btn" type="button">Mengerti</button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const parameterContainer = document.getElementById('parameter-container');
        const promptEditor = document.getElementById('prompt-editor');
        const promptForm = document.getElementById('prompt-form');
        const promptValueInput = document.getElementById('prompt-value');

        const requiredParams = [];
        document.querySelectorAll('#parameter-container .param-btn').forEach(button => {
            requiredParams.push(button.childNodes[0].nodeValue);
        });

        function createTag(paramText) {
            const tag = document.createElement('span');
            tag.className = 'param-tag';
            if (paramText === '@{{userInput}}') {
                tag.classList.add('user-input');
            }
            tag.setAttribute('contenteditable', 'false');
            tag.textContent = paramText;
            return tag;
        }

        function setContent(text) {
            const editor = document.getElementById("prompt-editor");
            editor.innerHTML = text.replace(/\n/g, "<br>");
        }

        function formatMarkdown() {
            const selection = window.getSelection();
            if (!selection.rangeCount) return;
            const range = selection.getRangeAt(0);
            const cursorNode = selection.anchorNode;

            function replaceMarkdown(node) {
                if (node.nodeType === node.TEXT_NODE) return;

                let text = node.textContent;
                const fragment = document.createDocumentFragment();
                let lastIndex = 0;
                const combine = /\*\*(.*?)\*\*|_(.*?)_/g;
                let match;

                while ((match = combine.exec(text)) !== null) {
                    fragment.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));
                    let element;
                    let content;

                    if (match[1] !== undefined) {
                        element = document.createElement('b');
                        content = match[1];
                    } else {
                        element = document.createElement('i');
                        content = match[2];
                    }

                    element.textContent = content;
                    fragment.appendChild(element);
                    lastIndex = match.index + match[0].length;
                }

                fragment.appendChild(document.createTextNode(text.slice(lastIndex)));

                if (fragment.childNodes.length > 1) {
                    node.parentNode.replaceChild(fragment, node);
                }
            }

            if (cursorNode && cursorNode.parentNode === promptEditor) {
                replaceMarkdown(cursorNode);
            }
        }

        function getEditorText() {
            let result = '';
            const childNodes = promptEditor.childNodes;

            childNodes.forEach((node, index) => {
                if (node.nodeName === "DIV") {
                    result += node.textContent.trim();
                    if (index < childNodes.length - 1) {
                        result += "\n";
                    }
                } else if (node.nodeName === "BR") {
                    result += "\n";
                } else {
                    result += node.textContent;
                }
            });

            return result.replace(/\u00A0/g, ' ').trim();
        }

        function updateParamCounters() {
            const editorText = getEditorText();
            document.querySelectorAll('.param-btn').forEach(button => {
                const param = button.childNodes[0].nodeValue;
                const counterSpan = button.querySelector('.param-counter');
                const escapedParam = param.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                const regex = new RegExp(escapedParam, 'g');
                const count = (editorText.match(regex) || []).length;
                counterSpan.textContent = count;
                counterSpan.classList.toggle('visible', count > 0);
            });
        }

        function addTag(paramText) {
            promptEditor.focus();
            const selection = window.getSelection();
            if (!selection.rangeCount) return;

            const range = selection.getRangeAt(0);
            range.deleteContents();

            const tag = createTag(paramText);
            const spaceBefore = document.createTextNode('\u00A0');
            const spaceAfter = document.createTextNode('\u00A0');

            range.insertNode(spaceBefore);
            range.insertNode(tag);
            range.insertNode(spaceAfter);

            range.setStartAfter(spaceBefore);
            range.collapse(true);
            selection.removeAllRanges();
            selection.addRange(range);

            updateParamCounters();
        }

        parameterContainer.addEventListener('click', function (e) {
            const button = e.target.closest('.param-btn');
            if (button) {
                e.preventDefault();
                const parameter = button.childNodes[0].nodeValue;
                addTag(parameter);
            }
        });

        promptEditor.addEventListener('input', function (e) {
            if (e.inputType === 'insertText') {
                const selection = window.getSelection();
                const node = selection.anchorNode;

                if (node && node.nodeType === Node.TEXT_NODE) {
                    const text = node.textContent;
                    const match = text.match(/(\{\{[a-zA-Z0-9_]+\}\})/);

                    if (match) {
                        const paramText = match[1];
                        if (requiredParams.includes(paramText)) {
                            const range = selection.getRangeAt(0);
                            const textNode = node;

                            range.setStart(textNode, text.indexOf(paramText));
                            range.setEnd(textNode, text.indexOf(paramText) + paramText.length);
                            range.deleteContents();

                            const tag = createTag(paramText);
                            const spaceAfter = document.createTextNode('\u00A0');

                            range.insertNode(spaceAfter);
                            range.insertNode(tag);

                            range.setStartAfter(spaceAfter);
                            range.collapse(true);
                            selection.removeAllRanges();
                            selection.addRange(range);
                        }
                    }
                }
            }
            updateParamCounters();
        });

        function renderInitialTags() {
            const nodes = Array.from(promptEditor.childNodes);

            nodes.forEach(node => {
                if (node.nodeType === Node.TEXT_NODE) {
                    const text = node.textContent;
                    const regex = /(\{\{[a-zA-Z0-9_]+\}\})/g;

                    if (regex.test(text)) {
                        const fragment = document.createDocumentFragment();
                        let lastIndex = 0;

                        text.replace(regex, (match, _, index) => {
                            if (index > lastIndex) {
                                fragment.appendChild(document.createTextNode(text.slice(lastIndex, index)));
                            }

                            if (requiredParams.includes(match)) {
                                const tag = createTag(match);
                                fragment.appendChild(tag);
                            } else {
                                fragment.appendChild(document.createTextNode(match));
                            }

                            lastIndex = index + match.length;
                        });

                        if (lastIndex < text.length) {
                            fragment.appendChild(document.createTextNode(text.slice(lastIndex)));
                        }

                        node.replaceWith(fragment);
                    }
                }
            });
        }

        const alertModal = document.getElementById('custom-alert-modal');
        const alertTitle = document.getElementById('alert-title');
        const alertMessage = document.getElementById('alert-message');
        const alertCloseBtn = document.getElementById('alert-close-btn');
        const alertIcon = document.getElementById('alert-icon');
        
        const successIcon = `<div style="background: #effdf4; padding: 8px; border-radius:50%; display:flex;"><svg width="22" height="22" style="color: #16A34A;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>`;
        const errorIcon = `<div style="background: #fff5f5; padding: 8px; border-radius:50%; display:flex;"><svg width="22" height="22" style="color: #DC2626;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg></div>`;

        function showCustomAlert(title, message, type = 'error') {
            alertTitle.textContent = title;
            alertMessage.innerHTML = message;
            alertIcon.innerHTML = type === 'success' ? successIcon : errorIcon;
            alertCloseBtn.style.backgroundColor = type === 'success' ? '#534ab7' : '#DC2626';
            alertModal.classList.add('visible');
        }

        function hideCustomAlert() {
            alertModal.classList.remove('visible');
        }

        alertCloseBtn.addEventListener('click', hideCustomAlert);
        alertModal.addEventListener('click', (event) => {
            if (event.target === alertModal) hideCustomAlert();
        });

        promptForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const promptText = getEditorText();
            promptValueInput.value = promptText;

            const missingParams = [];
            requiredParams.forEach(param => {
                if (!promptText.includes(param)) {
                    missingParams.push(`<li><code>${param}</code></li>`);
                }
            });

            if (missingParams.length > 0) {
                const errorMessage = 'Parameter berikut wajib ada di dalam prompt template:<ul>' + missingParams.join('') + '</ul>';
                showCustomAlert('Validasi Gagal', errorMessage, 'error');
            } else {
                e.target.submit();
            }
        });

        document.addEventListener('DOMContentLoaded', () => {
            renderInitialTags();
            updateParamCounters();
        });
    </script>
@endpush