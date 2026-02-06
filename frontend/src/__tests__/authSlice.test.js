import authReducer, { logout } from '../store/slices/authSlice';

describe('Auth Slice', () => {
  test('should handle logout', () => {
    const previousState = {
      user: { id: 1, email: 'test@example.com' },
      token: 'fake-token',
      isAuthenticated: true,
      loading: false,
      error: null,
    };

    const newState = authReducer(previousState, logout());

    expect(newState.user).toBeNull();
    expect(newState.token).toBeNull();
    expect(newState.isAuthenticated).toBe(false);
  });

  test('should handle login pending', () => {
    const previousState = {
      user: null,
      token: null,
      isAuthenticated: false,
      loading: false,
      error: null,
    };

    const action = { type: 'auth/login/pending' };
    const newState = authReducer(previousState, action);

    expect(newState.loading).toBe(true);
    expect(newState.error).toBeNull();
  });
});
