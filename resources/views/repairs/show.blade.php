@extends('layouts.template')

@php
/**
 * Helper function to render structured JSON response from AI
 */
function renderStructuredResponse($data) {
    $html = '';
    
    // Handle redirect/off-topic
    if (!empty($data['redirect'])) {
        return '<div style="padding: 12px; background: #fff3e0; border-left: 4px solid #f57c00; border-radius: 2px; color: #e65100;"><strong>⚠️ Off-Topic:</strong> ' . htmlspecialchars($data['redirect']) . '</div>';
    }
    
    if (!empty($data['title'])) {
        $html .= '<div style="font-weight: bold; margin-bottom: 8px; color: #1976d2;">' . htmlspecialchars($data['title']) . '</div>';
    }
    
    if (!empty($data['summary'])) {
        $html .= '<div style="margin-bottom: 8px; color: #555;">' . htmlspecialchars($data['summary']) . '</div>';
    }
    
    if (!empty($data['diagnosis'])) {
        $html .= '<div style="margin-bottom: 8px; line-height: 1.5;">' . htmlspecialchars($data['diagnosis']) . '</div>';
    }
    
    if (!empty($data['components']) && is_array($data['components'])) {
        $html .= '<div style="margin-bottom: 8px; margin-top: 8px;"><strong style="color: #d32f2f;">Components:</strong><ul style="margin: 4px 0; padding-left: 20px;">';
        foreach ($data['components'] as $comp) {
            $html .= '<li>' . htmlspecialchars($comp) . '</li>';
        }
        $html .= '</ul></div>';
    }
    
    if (!empty($data['possible_causes']) && is_array($data['possible_causes'])) {
        $html .= '<div style="margin-bottom: 8px;"><strong style="color: #f57c00;">Possible Causes:</strong><ol style="margin: 4px 0; padding-left: 20px;">';
        foreach ($data['possible_causes'] as $cause) {
            $html .= '<li>' . htmlspecialchars($cause) . '</li>';
        }
        $html .= '</ol></div>';
    }
    
    if (!empty($data['recommendations']) && is_array($data['recommendations'])) {
        $html .= '<div style="margin-bottom: 8px;"><strong style="color: #388e3c;">Recommendations:</strong><ol style="margin: 4px 0; padding-left: 20px;">';
        foreach ($data['recommendations'] as $rec) {
            $html .= '<li>' . htmlspecialchars($rec) . '</li>';
        }
        $html .= '</ol></div>';
    }
    
    if (!empty($data['urgency'])) {
        $urgencyColor = $data['urgency'] === 'High' ? '#d32f2f' : ($data['urgency'] === 'Medium' ? '#f57c00' : '#388e3c');
        $html .= '<div style="margin-bottom: 8px;"><strong>Urgency:</strong> <span style="color: ' . $urgencyColor . ';">' . htmlspecialchars($data['urgency']) . '</span></div>';
    }
    
    if (!empty($data['next_step'])) {
        $html .= '<div style="margin-top: 8px; padding: 8px; background: #fff3e0; border-left: 3px solid #f57c00; border-radius: 2px;"><strong>Next:</strong> ' . htmlspecialchars($data['next_step']) . '</div>';
    }
    
    return $html;
}
@endphp

@section('content')
<div class="container">
    <h3 class="mb-3">
        Repair Session – {{ ucfirst($repair->device_type) }} ({{ $repair->brand }})
    </h3>

    <p class="text-muted">
        Status: <strong>{{ ucfirst($repair->status) }}</strong>
    </p>

    <hr>

    {{-- CHAT HISTORY --}}
    <div id="chat-box" class="border rounded p-3 mb-3"
         style="height: 350px; overflow-y: auto; background: #f9f9f9;">
        @foreach ($messages as $msg)
            <div class="mb-3 p-2 rounded" style="background: {{ $msg->sender === 'ai' ? '#e3f2fd' : '#f0f0f0' }};">
                <strong>{{ $msg->sender === 'ai' ? 'SAiERA' : 'You' }}:</strong>
                @if ($msg->image_path)
                    <div class="ms-2 mt-2">
                        <img src="/storage/{{ $msg->image_path }}" 
                             alt="User uploaded image" 
                             style="max-width: 100%; max-height: 200px; border-radius: 4px; margin-bottom: 8px;"
                             onerror="this.parentElement.innerHTML = '<span style=\"color: #999;\">[Image Uploaded]</span>';">
                    </div>
                @endif
                @if ($msg->message)
                    <div class="ms-2">
                        @php
                            $isStructured = false;
                            $jsonData = null;
                            $messageContent = trim($msg->message);
                            
                            // Remove markdown code fence markers if present
                            $messageContent = preg_replace('/^```json\s*/', '', $messageContent);
                            $messageContent = preg_replace('/^```\s*/', '', $messageContent);
                            $messageContent = preg_replace('/\s*```$/', '', $messageContent);
                            $messageContent = trim($messageContent);
                            
                            // Try to parse as JSON
                            if (!empty($messageContent) && substr($messageContent, 0, 1) === '{') {
                                $jsonData = json_decode($messageContent, true);
                                
                                // Check if it's structured JSON (has any of the expected fields)
                                if (is_array($jsonData) && !empty($jsonData)) {
                                    $isStructured = isset($jsonData['title']) || 
                                                   isset($jsonData['diagnosis']) || 
                                                   isset($jsonData['next_step']) || 
                                                   isset($jsonData['possible_causes']) || 
                                                   isset($jsonData['recommendations']) || 
                                                   isset($jsonData['urgency']) || 
                                                   isset($jsonData['components']);
                                }
                            }
                            
                            if ($isStructured && $jsonData) {
                                echo renderStructuredResponse($jsonData);
                            } else {
                                echo htmlspecialchars($msg->message);
                            }
                        @endphp
                    </div>
                @endif
            </div>
        @endforeach
    </div>

    {{-- IMAGE UPLOAD --}}
    <div class="mb-2">
        <input type="file" id="image" class="form-control">
    </div>

    {{-- MESSAGE INPUT --}}
    @if ($repair->status !== 'completed')
        <div class="input-group mb-3">
            <input type="text" id="message"
                   class="form-control"
                   placeholder="Describe the issue or ask a question...">
            <button class="btn btn-primary" id="send-btn">
                Send
            </button>
        </div>
    @endif

    {{-- ACTION BUTTONS --}}
    <div class="d-flex gap-2">
        @if ($repair->status !== 'completed')
            <form method="POST" action="{{ route('repairs.pause', $repair) }}">
                @csrf
                <button class="btn btn-warning">Pause Repair</button>
            </form>

            <form method="POST" action="{{ route('repairs.finish', $repair) }}">
                @csrf
                <button class="btn btn-success">Finish Repair</button>
            </form>
        @endif

        <a href="{{ route('repairs.index') }}" class="btn btn-secondary">
            Back to Repairs
        </a>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.getElementById('send-btn')?.addEventListener('click', sendMessage);

function sendMessage() {
    const message = document.getElementById('message').value;
    const image   = document.getElementById('image').files[0];

    if (!message && !image) return;

    // Display user message in chat
    displayUserMessage(message, image);
    
    document.getElementById('message').value = '';
    document.getElementById('image').value = '';

    const formData = new FormData();
    if (message) formData.append('message', message);
    if (image) formData.append('image', image);

    // Show loading indicator
    const loadingMsg = appendMessage('SAiERA', '');
    const responseDiv = loadingMsg.querySelector('.ms-2');
    
    fetch("{{ route('repairs.chat.stream', $repair) }}", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },
        body: formData
    })
    .then(res => {
        if (!res.ok) {
            throw new Error(`HTTP error! status: ${res.status}`);
        }
        return res;
    })
    .then(res => {
        const reader = res.body.getReader();
        const decoder = new TextDecoder();

        function read() {
            return reader.read().then(({ done, value }) => {
                if (done) {
                    // Remove loading indicator when done
                    if (responseDiv.innerHTML === '⏳ Thinking...') {
                        responseDiv.innerHTML = '';
                    }
                    return;
                }

                const chunk = decoder.decode(value, { stream: true });
                const lines = chunk.split('\n');

                for (const line of lines) {
                    if (line.startsWith('data: ')) {
                        try {
                            const data = JSON.parse(line.slice(6));
                            
                            if (data.type === 'structured' && data.data) {
                                // Render structured JSON response
                                responseDiv.innerHTML = renderStructuredResponse(data.data);
                                const chatBox = document.getElementById('chat-box');
                                chatBox.scrollTop = chatBox.scrollHeight;
                            } else if (data.type === 'plain' && data.text) {
                                // Fallback to plain text - but check if it's actually JSON
                                let textContent = data.text;
                                
                                // Remove markdown code fences if present
                                textContent = textContent.replace(/^```json\s*/, '').replace(/^```\s*/, '').replace(/\s*```$/, '').trim();
                                
                                // Try to detect if this is structured JSON
                                if (textContent.startsWith('{')) {
                                    try {
                                        const jsonData = JSON.parse(textContent);
                                        if (isStructuredData(jsonData)) {
                                            responseDiv.innerHTML = renderStructuredResponse(jsonData);
                                        } else {
                                            responseDiv.textContent = data.text;
                                        }
                                    } catch (e) {
                                        responseDiv.textContent = data.text;
                                    }
                                } else {
                                    responseDiv.textContent = data.text;
                                }
                                const chatBox = document.getElementById('chat-box');
                                chatBox.scrollTop = chatBox.scrollHeight;
                            } else if (data.done) {
                                // Response complete
                                console.log('Stream complete');
                            } else if (data.error) {
                                responseDiv.innerHTML = '<span style="color: red;">Error: ' + escapeHtml(data.error) + '</span>';
                            }
                        } catch (e) {
                            console.error('Parse error:', e);
                        }
                    }
                }

                return read();
            });
        }

        // Show initial loading indicator
        responseDiv.innerHTML = '⏳ Thinking...';
        return read();
    })
    .catch(error => {
        console.error('Error:', error);
        responseDiv.innerHTML = '<span style="color: red;">AI error: ' + error.message + '</span>';
    });
}

function isStructuredData(data) {
    // Check if object has any of the structured response fields
    return data && typeof data === 'object' && (
        'redirect' in data ||
        'title' in data ||
        'diagnosis' in data ||
        'next_step' in data ||
        'possible_causes' in data ||
        'recommendations' in data ||
        'urgency' in data ||
        'components' in data
    );
}

function displayUserMessage(text, imageFile) {
    const chatBox = document.getElementById('chat-box');
    const msgDiv = document.createElement('div');
    msgDiv.classList.add('mb-3', 'p-2', 'rounded');
    msgDiv.style.background = '#f0f0f0';

    // Build HTML structure
    let html = '<strong>You:</strong>';
    
    // If there's an image, display it with FileReader
    if (imageFile) {
        const reader = new FileReader();
        reader.onload = function(e) {
            const imgHtml = `<div class="ms-2 mt-2"><img src="${e.target.result}" alt="User uploaded image" style="max-width: 100%; max-height: 200px; border-radius: 4px; margin-bottom: 8px;"></div>`;
            const textHtml = text ? `<div class="ms-2">${escapeHtml(text)}</div>` : '';
            msgDiv.innerHTML = html + imgHtml + textHtml;
            chatBox.scrollTop = chatBox.scrollHeight;
        };
        reader.readAsDataURL(imageFile);
        msgDiv.innerHTML = html; // Show at least the "You:" label while loading
    } else {
        // No image, just text
        if (text) {
            html += `<div class="ms-2">${escapeHtml(text)}</div>`;
        }
        msgDiv.innerHTML = html;
    }
    
    chatBox.appendChild(msgDiv);
    chatBox.scrollTop = chatBox.scrollHeight;
}

function appendMessage(sender, text) {
    const chatBox = document.getElementById('chat-box');
    const msgDiv = document.createElement('div');
    msgDiv.className = 'mb-3 p-2 rounded';
    
    // Check if sender is 'SAiERA' or 'ai' for blue, otherwise use user color
    const bgColor = (sender === 'ai' || sender === 'SAiERA') ? '#e3f2fd' : '#f0f0f0';
    msgDiv.style.cssText = `background: ${bgColor}; margin-bottom: 12px; padding: 8px; border-radius: 4px;`;
    
    // Debug log
    console.log(`Creating ${sender} message with background: ${bgColor}, computed: ${getComputedStyle(msgDiv).backgroundColor}`);

    msgDiv.innerHTML = `<strong>${sender}:</strong><div class="ms-2">${text}</div>`;
    chatBox.appendChild(msgDiv);
    
    // Verify after adding to DOM
    console.log(`After adding to DOM, computed background: ${getComputedStyle(msgDiv).backgroundColor}`);

    chatBox.scrollTop = chatBox.scrollHeight;
    return msgDiv;
}

function renderStructuredResponse(data) {
    let html = '';
    
    // Handle redirect/off-topic
    if (data.redirect) {
        html += `<div style="padding: 12px; background: #fff3e0; border-left: 4px solid #f57c00; border-radius: 2px; color: #e65100;"><strong>⚠️ Off-Topic:</strong> ${escapeHtml(data.redirect)}</div>`;
        return html;
    }
    
    if (data.title) {
        html += `<div style="font-weight: bold; margin-bottom: 8px; color: #1976d2;">${escapeHtml(data.title)}</div>`;
    }
    
    if (data.summary) {
        html += `<div style="margin-bottom: 8px; color: #555;">${escapeHtml(data.summary)}</div>`;
    }
    
    if (data.diagnosis) {
        html += `<div style="margin-bottom: 8px; line-height: 1.5;">${escapeHtml(data.diagnosis)}</div>`;
    }
    
    if (data.components && Array.isArray(data.components) && data.components.length > 0) {
        html += '<div style="margin-bottom: 8px; margin-top: 8px;"><strong style="color: #d32f2f;">Components:</strong><ul style="margin: 4px 0; padding-left: 20px;">';
        data.components.forEach(comp => {
            html += `<li>${escapeHtml(comp)}</li>`;
        });
        html += '</ul></div>';
    }
    
    if (data.possible_causes && Array.isArray(data.possible_causes) && data.possible_causes.length > 0) {
        html += '<div style="margin-bottom: 8px;"><strong style="color: #f57c00;">Possible Causes:</strong><ol style="margin: 4px 0; padding-left: 20px;">';
        data.possible_causes.forEach(cause => {
            html += `<li>${escapeHtml(cause)}</li>`;
        });
        html += '</ol></div>';
    }
    
    if (data.recommendations && Array.isArray(data.recommendations) && data.recommendations.length > 0) {
        html += '<div style="margin-bottom: 8px;"><strong style="color: #388e3c;">Recommendations:</strong><ol style="margin: 4px 0; padding-left: 20px;">';
        data.recommendations.forEach(rec => {
            html += `<li>${escapeHtml(rec)}</li>`;
        });
        html += '</ol></div>';
    }
    
    if (data.urgency) {
        const urgencyColor = data.urgency === 'High' ? '#d32f2f' : data.urgency === 'Medium' ? '#f57c00' : '#388e3c';
        html += `<div style="margin-bottom: 8px;"><strong>Urgency:</strong> <span style="color: ${urgencyColor};">${escapeHtml(data.urgency)}</span></div>`;
    }
    
    if (data.next_step) {
        html += `<div style="margin-top: 8px; padding: 8px; background: #fff3e0; border-left: 3px solid #f57c00; border-radius: 2px;"><strong>Next:</strong> ${escapeHtml(data.next_step)}</div>`;
    }
    
    return html;
}

function escapeHtml(text) {
    const map = {
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;'
    };
    return text.replace(/[&<>"']/g, m => map[m]);
}
</script>
@endsection
