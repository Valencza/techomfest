@extends('layouts.app')
@section('content')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .ll-root { font-family: 'Inter', sans-serif; }

    .ll-header {
        display: flex; align-items: center;
        justify-content: space-between; flex-wrap: wrap;
        gap: 12px; margin-bottom: 24px;
    }
    .ll-title {
        font-size: 26px; font-weight: 700;
        color: #16143a; letter-spacing: -0.5px;
    }

    .ll-card {
        background: #fff; border: 1px solid #ebe8f8;
        border-radius: 16px; overflow: hidden;
        box-shadow: 0 2px 8px rgba(83,74,183,.07);
    }
    .ll-card-body { padding: 28px; }

    .ll-alert-danger {
        padding: 12px 14px; border-radius: 10px; font-size: 13.5px;
        background: #fef2f2; border: 1px solid #fecaca;
        color: #dc2626; margin-bottom: 22px;
    }
    .ll-alert-danger ul { margin: 0; padding-left: 16px; }
    .ll-alert-danger li { margin-top: 3px; }

    .ll-field { display: flex; flex-direction: column; gap: 7px; margin-bottom: 22px; }
    .ll-label {
        font-size: 11px; font-weight: 700;
        letter-spacing: .08em; text-transform: uppercase; color: #9d99c4;
    }
    .ll-input, .ll-select {
        width: 100%; background: #faf9ff; border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 11px 14px; color: #16143a;
        font-family: 'Inter', sans-serif; font-size: 14px;
        outline: none; transition: border-color .18s, box-shadow .18s, background .18s;
    }
    .ll-input::placeholder { color: #c4c0e8; }
    .ll-input:focus, .ll-select:focus {
        border-color: #534ab7; background: #fff;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }

    /* ── Parameter buttons ── */
    .ll-param-box {
        background: #faf9ff; border: 1.5px solid #e8e4f8;
        border-radius: 10px; padding: 14px 16px;
    }
    #parameter-container { display: flex; flex-wrap: wrap; gap: 10px; }

    .param-btn {
        position: relative;
        padding: 6px 12px;
        border-radius: 100px;
        background-color: #ede9ff;
        color: #534ab7;
        font-size: 13px;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        cursor: pointer;
        transition: all 0.18s ease-in-out;
        border: 1.5px solid transparent;
    }

    .param-btn:hover {
        background-color: #ddd6fe;
        border-color: #c4bef0;
        transform: scale(1.04);
    }

    .param-btn.user-input {
        background-color: #fef2f2;
        color: #dc2626;
    }
    .param-tag.user-input {
        background-color: #fef2f2;
        color: #dc2626;
    }

    .param-btn.user-input:hover {
        background-color: #fecaca;
    }

    .param-counter {
        position: absolute;
        top: -6px;
        right: -4px;
        background-color: #534ab7;
        color: white;
        font-size: 10px;
        font-weight: bold;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid white;
        transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
        transform: scale(0.2);
        opacity: 0;
    }

    .param-counter.visible {
        transform: scale(1);
        opacity: 1;
    }

    .ll-hint {
        margin-top: 10px;
        font-size: 12px;
        color: #9d99c4;
    }

    /* ── Prompt editor ── */
    #prompt-editor {
        min-height: 10rem;
        width: 100%;
        background: #faf9ff;
        padding: 11px 14px;
        border: 1.5px solid #e8e4f8;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 14px;
        line-height: 1.7;
        color: #16143a;
        cursor: text;
        outline: none;
        transition: border-color .18s, box-shadow .18s, background .18s;
    }

    #prompt-editor:focus {
        border-color: #534ab7;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(83,74,183,.1);
    }

    #prompt-editor:empty:before {
        content: '{{ __('placeholder prompt') }}';
        color: #c4c0e8;
        font-style: italic;
        pointer-events: none;
    }

    .param-tag {
        display: inline-block;
        background-color: #ede9ff;
        color: #534ab7;
        border-radius: 4px;
        padding: 3px 6px;
        font-weight: 700;
        font-size: 0.92em;
        margin: 0 2px;
        user-select: none;
        cursor: pointer;
    }

    /* ── Actions ── */
    .ll-actions {
        display: flex; gap: 10px;
        border-top: 1px solid #f0edfb;
        padding-top: 20px; margin-top: 4px;
    }
    .ll-btn-save {
        display: inline-flex; align-items: center; gap: 7px;
        background: #534ab7; color: #fff; border: none;
        border-radius: 10px; padding: 10px 22px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: background .2s;
    }
    .ll-btn-save:hover { background: #3f36a0; }
    .ll-btn-cancel {
        display: inline-flex; align-items: center; gap: 7px;
        background: transparent; color: #6b7280;
        border: 1.5px solid #e8e4f8; border-radius: 10px;
        padding: 10px 20px; font-size: 13px; font-weight: 500;
        text-decoration: none; transition: all .18s;
        font-family: 'Inter', sans-serif;
    }
    .ll-btn-cancel:hover { border-color: #c4c0e8; color: #374151; background: #faf9ff; }

    /* ── Custom alert modal ── */
    #custom-alert-modal {
        position: fixed;
        inset: 0;
        background-color: rgba(22, 20, 58, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 50;
        opacity: 0;
        visibility: hidden;
        transition: opacity 0.3s ease, visibility 0.3s ease;
    }

    #custom-alert-modal.visible {
        opacity: 1;
        visibility: visible;
    }

    #alert-box {
        background-color: #fff;
        padding: 24px;
        border-radius: 16px;
        box-shadow: 0 8px 32px rgba(83,74,183,.18);
        width: 91.666667%;
        max-width: 448px;
        transition: transform 0.3s ease;
        transform: scale(0.95);
        font-family: 'Inter', sans-serif;
    }

    #custom-alert-modal.visible #alert-box {
        transform: scale(1);
    }

    #alert-content {
        display: flex;
        align-items: flex-start;
    }

    #alert-icon {
        flex-shrink: 0;
        width: 40px;
        height: 40px;
        border-radius: 9999px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #alert-text {
        margin-left: 16px;
    }

    #alert-text h3 {
        margin: 0;
        font-size: 16px;
        font-weight: 700;
        color: #16143a;
    }

    #alert-text div {
        margin-top: 8px;
        font-size: 13px;
        color: #6b7280;
    }

    #alert-text code {
        font-family: 'Source Code Pro', monospace;
        background-color: #f0edfb;
        color: #534ab7;
        padding: 2px 5px;
        border-radius: 5px;
    }

    #alert-text ul {
        padding-left: 20px;
        margin-top: 8px;
    }

    #alert-actions {
        margin-top: 20px;
        display: flex;
        justify-content: flex-end;
    }

    #alert-close-btn {
        display: inline-flex; align-items: center; gap: 7px;
        color: #fff; border: none;
        border-radius: 10px; padding: 10px 22px;
        font-size: 13px; font-weight: 600; cursor: pointer;
        font-family: 'Inter', sans-serif; transition: opacity .2s;
    }
    #alert-close-btn:hover { opacity: .88; }
</style>

<div class="ll-root">
    <div class="ll-header">
        <div class="ll-title">{{ __('add profile prompt') }}</div>
    </div>

    <div class="ll-card">
        <div class="ll-card-body">

            <form action="{{ route('asesor.chatconfiguration.store') }}" method="post" id="prompt-form">
                @csrf

                @if ($errors->any())
                    <div class="ll-alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="ll-field">
                    <label class="ll-label">{{ __('profile name') }}</label>
                    {!! Form::text('nameProfile', '', ['class' => 'll-input', 'autofocus' => true, 'placeholder' => __('profile name') . '...']) !!}
                </div>

                <div id="soal"></div>

                <div class="ll-field">
                    <label class="ll-label">{{ __('model ai') }}</label>
                    <select class="ll-select" name="model" id="model">
                        <option value="">None</option>
                        @foreach($getModels as $model)
                            <option value="{{ $model['name'] }}">{{ $model['name'] }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="ll-field">
                    <label class="ll-label">{{ __('required parameter') }}</label>
                    <div class="ll-param-box">
                        <div id="parameter-container">
                            <button class="param-btn">@{{soal_bacaan}}<span class="param-counter"></span></button>
                            <button class="param-btn">@{{claim}}<span class="param-counter"></span></button>
                            <button class="param-btn">@{{grounds}}<span class="param-counter"></span></button>
                            <button class="param-btn">@{{warrants}}<span class="param-counter"></span></button>
                            <button class="param-btn">@{{wrongGrounds1}}<span class="param-counter"></span></button>
                            <button class="param-btn">@{{wrongGrounds2}}<span class="param-counter"></span></button>
                            <button class="param-btn">@{{wrongWarrants1}}<span class="param-counter"></span></button>
                            <button class="param-btn">@{{wrongWarrants2}}<span class="param-counter"></span></button>
                            <button class="param-btn user-input">@{{userInput}}<span class="param-counter"></span></button>
                        </div>
                    </div>
                    <p class="ll-hint">{{ __('helper text') }}</p>
                </div>

                <div class="ll-field">
                    <label class="ll-label" for="prompt-editor">{{ __('template prompt') }}</label>
                    <div id="prompt-editor" contenteditable="true"></div>
                    <input type="hidden" name="prompt" id="prompt-value">
                </div>

                <div class="ll-actions">
                    <button class="ll-btn-save" type="submit">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/>
                            <polyline points="17 21 17 13 7 13 7 21"/>
                            <polyline points="7 3 7 8 15 8"/>
                        </svg>
                        {{ __('save') }}
                    </button>
                    <a href="{{ route('asesor.chatconfiguration.index') }}" class="ll-btn-cancel">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="19" y1="12" x2="5" y2="12"/>
                            <polyline points="12 19 5 12 12 5"/>
                        </svg>
                        {{ __('cancel') }}
                    </a>
                </div>
            </form>

        </div>
    </div>
</div>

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
        })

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

        function formatMarkdown(){
            const selection = window.getSelection();
            if(!selection.rangeCount) return;
            const range = selection.getRangeAt(0);
            const cursorNode = selection.anchorNode;
            const cursorPos = selection.anchorOffset;

            function replaceMarkdown(node) {
                if(node.nodeType === node.TEXT_NODE) return;

                let text = node.textContent;
                const bold = /\*\*(.*?)\*\*/g;
                const italic = /_(.*?)_/g;

                const fragment = document.createDocumentFragment();
                let lastIndex = 0;

                const combine = /\*\*(.*?)\*\*|_(.*?)_/g;
                let match;

                while ((match = combine.exec(text)) !== null){
                    fragment.appendChild(document.createTextNode(text.slice(lastIndex, match.index)));

                    let element;
                    let content;

                    if(match[1] !== undefined){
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

                if(fragment.childNodes.length > 1){
                    node.parentNode.replaceChild(fragment, node);
                }
            }

            if(cursorNode && cursorNode.parentNode === promptEditor){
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
        })

        promptEditor.addEventListener('input', function (e) {
            if (e.inputType === 'insertText') {
                const selection = window.getSelection();
                const node = selection.anchorNode;

                if (node && node.nodeType === Node.TEXT_NODE) {
                    const text = node.textContent;
                    const match = text.match(/(\{\{[a-zA-Z0-9]+\}\})/);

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
        })

        const alertModal = document.getElementById('custom-alert-modal');
        const alertTitle = document.getElementById('alert-title');
        const alertMessage = document.getElementById('alert-message');
        const alertCloseBtn = document.getElementById('alert-close-btn');
        const alertIcon = document.getElementById('alert-icon');
        const successIcon = `<svg width="20" height="20" style="color: #16a34a;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;
        const errorIcon = `<svg width="20" height="20" style="color: #dc2626;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>`;

        function showCustomAlert(title, message, type = 'error') {
            alertTitle.textContent = title;
            alertMessage.innerHTML = message;
            alertIcon.innerHTML = type === 'success' ? successIcon : errorIcon;
            alertIcon.style.backgroundColor = type === 'success' ? '#dcfce7' : '#fef2f2';
            alertCloseBtn.style.backgroundColor = type === 'success' ? '#534ab7' : '#dc2626';
            alertModal.classList.add('visible');
        }

        function hideCustomAlert() {
            alertModal.classList.remove('visible');
        }

        alertCloseBtn.addEventListener('click', hideCustomAlert);
        alertModal.addEventListener('click', (event) => {
            if (event.target === alertModal) hideCustomAlert();
        });

        promptForm.addEventListener('submit', function(e) {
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
                const errorMessage = 'Parameter berikut wajib ada di dalam prompt:<ul>' + missingParams.join('') + '</ul>';
                showCustomAlert('Validasi Gagal', errorMessage, 'error');
            } else {
                e.target.submit();
            }
        });

        document.addEventListener('DOMContentLoaded', updateParamCounters);

    </script>
@endpush