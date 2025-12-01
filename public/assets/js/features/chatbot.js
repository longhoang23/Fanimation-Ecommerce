import { dom } from '../core/dom.js';
import { API_BASE } from '../core/constants.js';
import { translate } from '../core/i18n.js';
import { httpPostJson } from '../core/http.js';

function mapChatbotError(message) {
  if (!message) return translate('chatbot.error.failed');
  const mapping = {
    'Vui lòng nhập nội dung câu hỏi': 'chatbot.error.empty',
    'Chưa cấu hình OpenAI API key.': 'chatbot.error.apiKey'
  };
  const key = mapping[message];
  return key ? translate(key) : message;
}

function appendChatBubble(type, content) {
  if (!dom.chatWindow) return;
  const bubble = document.createElement('div');
  bubble.className = `chat-bubble ${type}`;
  bubble.textContent = content;
  dom.chatWindow.appendChild(bubble);
  dom.chatWindow.scrollTop = dom.chatWindow.scrollHeight;
}

async function handleChatSubmit(event) {
  event.preventDefault();
  if (!dom.chatForm) return;
  const formData = new FormData(dom.chatForm);
  const message = formData.get('message');

  if (!message) {
    appendChatBubble('bot error', translate('chatbot.error.empty'));
    return;
  }

  appendChatBubble('user', message);
  dom.chatForm.reset();

  try {
    const data = await httpPostJson(`/api/chat`, { message });
    appendChatBubble('bot', data.reply);
  } catch (error) {
    console.error(error);
    appendChatBubble('bot error', mapChatbotError(error?.message) || translate('chatbot.error.network'));
  }
}

export { handleChatSubmit, appendChatBubble };


