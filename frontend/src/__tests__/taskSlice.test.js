import taskReducer, { setFilter, clearError } from '../store/slices/taskSlice';

describe('Task Slice', () => {
  test('should handle setFilter', () => {
    const previousState = {
      tasks: [],
      currentTask: null,
      filter: 'all',
      loading: false,
      error: null,
    };

    const newState = taskReducer(previousState, setFilter('pending'));

    expect(newState.filter).toBe('pending');
  });

  test('should handle clearError', () => {
    const previousState = {
      tasks: [],
      currentTask: null,
      filter: 'all',
      loading: false,
      error: { general: 'Some error' },
    };

    const newState = taskReducer(previousState, clearError());

    expect(newState.error).toBeNull();
  });

  test('should handle fetchTasks pending', () => {
    const previousState = {
      tasks: [],
      currentTask: null,
      filter: 'all',
      loading: false,
      error: null,
    };

    const action = { type: 'tasks/fetchTasks/pending' };
    const newState = taskReducer(previousState, action);

    expect(newState.loading).toBe(true);
    expect(newState.error).toBeNull();
  });
});
