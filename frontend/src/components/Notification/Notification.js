import React, { useState, useEffect, useCallback } from 'react';
import './Notification.css';

let notificationId = 0;
let addNotificationHandler = null;

export const notify = {
  success: (message) => addNotificationHandler?.({ type: 'success', message }),
  error: (message) => addNotificationHandler?.({ type: 'error', message }),
  info: (message) => addNotificationHandler?.({ type: 'info', message }),
};

const Notification = () => {
  const [notifications, setNotifications] = useState([]);

  const addNotification = useCallback(({ type, message }) => {
    const id = ++notificationId;
    const endTime = Date.now() + 1500;

    setNotifications((prev) => [...prev, { id, type, message, endTime }]);
  }, []);

  useEffect(() => {
    addNotificationHandler = addNotification;
    return () => {
      addNotificationHandler = null;
    };
  }, [addNotification]);

  useEffect(() => {
    if (notifications.length === 0) return;

    const checkExpired = () => {
      const now = Date.now();
      setNotifications((prev) => prev.filter((n) => n.endTime > now));
    };

    const interval = setInterval(checkExpired, 100);
    return () => clearInterval(interval);
  }, [notifications.length]);

  const removeNotification = (id) => {
    setNotifications((prev) => prev.filter((n) => n.id !== id));
  };

  return (
    <div className="notification-container">
      {notifications.map((n) => (
        <div
          key={n.id}
          className={`notification notification-${n.type}`}
          onClick={() => removeNotification(n.id)}
        >
          {n.message}
        </div>
      ))}
    </div>
  );
};

export default Notification;
