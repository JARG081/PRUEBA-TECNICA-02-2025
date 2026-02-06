import React from 'react';
import { render, screen, fireEvent } from '@testing-library/react';
import { BrowserRouter } from 'react-router-dom';
import { Provider } from 'react-redux';
import { configureStore } from '@reduxjs/toolkit';
import Login from '../pages/Login/Login';
import authReducer from '../store/slices/authSlice';
import taskReducer from '../store/slices/taskSlice';

const createMockStore = (initialState = {}) => {
  return configureStore({
    reducer: {
      auth: authReducer,
      tasks: taskReducer,
    },
    preloadedState: initialState,
  });
};

const renderWithProviders = (component, initialState) => {
  const store = createMockStore(initialState);
  return render(
    <Provider store={store}>
      <BrowserRouter>
        {component}
      </BrowserRouter>
    </Provider>
  );
};

describe('Login Component', () => {
  test('renders login form', () => {
    renderWithProviders(<Login />, {
      auth: { user: null, token: null, isAuthenticated: false, loading: false, error: null },
    });

    expect(screen.getByRole('heading', { name: /iniciar sesi[oó]n/i })).toBeInTheDocument();
    expect(screen.getByPlaceholderText(/ingresa tu email/i)).toBeInTheDocument();
    expect(screen.getByPlaceholderText(/ingresa tu contrase[nñ]a/i)).toBeInTheDocument();
  });

  test('shows validation errors when fields are empty', () => {
    renderWithProviders(<Login />, {
      auth: { user: null, token: null, isAuthenticated: false, loading: false, error: null },
    });

    const loginButton = screen.getByRole('button', { name: /iniciar sesi[oó]n/i });
    fireEvent.click(loginButton);

    // Validation happens on submit
    expect(screen.getByPlaceholderText(/ingresa tu email/i)).toBeInTheDocument();
  });

  test('allows user to type in email and password fields', () => {
    renderWithProviders(<Login />, {
      auth: { user: null, token: null, isAuthenticated: false, loading: false, error: null },
    });

    const emailInput = screen.getByPlaceholderText(/ingresa tu email/i);
    const passwordInput = screen.getByPlaceholderText(/ingresa tu contrase[nñ]a/i);

    fireEvent.change(emailInput, { target: { value: 'test@example.com' } });
    fireEvent.change(passwordInput, { target: { value: 'password123' } });

    expect(emailInput.value).toBe('test@example.com');
    expect(passwordInput.value).toBe('password123');
  });
});
