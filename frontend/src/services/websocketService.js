export class WebSocketService {
  constructor() {
    this.ws = null;
    this.userId = null;
    this.listeners = [];
  }

  connect(userId) {
    const WS_URL = process.env.REACT_APP_WS_URL || 'ws://localhost:8081';
    
    this.userId = userId;
    this.ws = new WebSocket(WS_URL);

    this.ws.onopen = () => {
      console.log('WebSocket connected');
      // Authenticate with user ID
      this.send({
        type: 'auth',
        user_id: userId,
      });
    };

    this.ws.onmessage = (event) => {
      try {
        const data = JSON.parse(event.data);
        this.notifyListeners(data);
      } catch (error) {
        console.error('WebSocket message parse error:', error);
      }
    };

    this.ws.onerror = (error) => {
      console.error('WebSocket error:', error);
    };

    this.ws.onclose = () => {
      console.log('WebSocket disconnected');
      // Attempt to reconnect after 5 seconds
      setTimeout(() => {
        if (this.userId) {
          this.connect(this.userId);
        }
      }, 5000);
    };
  }

  disconnect() {
    if (this.ws) {
      this.ws.close();
      this.ws = null;
      this.userId = null;
      this.listeners = [];
    }
  }

  send(data) {
    if (this.ws && this.ws.readyState === WebSocket.OPEN) {
      this.ws.send(JSON.stringify(data));
    }
  }

  addListener(callback) {
    this.listeners.push(callback);
  }

  removeListener(callback) {
    this.listeners = this.listeners.filter((listener) => listener !== callback);
  }

  notifyListeners(data) {
    this.listeners.forEach((listener) => listener(data));
  }
}

export const wsService = new WebSocketService();
