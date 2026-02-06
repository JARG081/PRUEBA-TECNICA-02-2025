import { createSlice, createAsyncThunk } from '@reduxjs/toolkit';
import { taskService } from '../../services/taskService';

const initialState = {
  tasks: [],
  currentTask: null,
  filter: 'all', // 'all', 'pending', 'in_progress', 'done'
  loading: false,
  error: null,
};

// Async thunks
export const fetchTasks = createAsyncThunk(
  'tasks/fetchTasks',
  async (status = null, { rejectWithValue }) => {
    try {
      const response = await taskService.getTasks(status);
      if (!response.success) {
        return rejectWithValue(response.errors);
      }
      return response.data.tasks;
    } catch (error) {
      return rejectWithValue(error.response?.data?.errors || { general: 'Failed to fetch tasks' });
    }
  }
);

export const createTask = createAsyncThunk(
  'tasks/createTask',
  async (taskData, { rejectWithValue }) => {
    try {
      const response = await taskService.createTask(taskData);
      if (!response.success) {
        return rejectWithValue(response.errors);
      }
      return response.data.task;
    } catch (error) {
      return rejectWithValue(error.response?.data?.errors || { general: 'Failed to create task' });
    }
  }
);

export const updateTask = createAsyncThunk(
  'tasks/updateTask',
  async ({ id, data }, { rejectWithValue }) => {
    try {
      const response = await taskService.updateTask(id, data);
      if (!response.success) {
        return rejectWithValue(response.errors);
      }
      return response.data.task;
    } catch (error) {
      return rejectWithValue(error.response?.data?.errors || { general: 'Failed to update task' });
    }
  }
);

export const deleteTask = createAsyncThunk(
  'tasks/deleteTask',
  async (taskId, { rejectWithValue }) => {
    try {
      const response = await taskService.deleteTask(taskId);
      if (!response.success) {
        return rejectWithValue(response.errors);
      }
      return taskId;
    } catch (error) {
      return rejectWithValue(error.response?.data?.errors || { general: 'Failed to delete task' });
    }
  }
);

const taskSlice = createSlice({
  name: 'tasks',
  initialState,
  reducers: {
    setFilter: (state, action) => {
      state.filter = action.payload;
    },
    setCurrentTask: (state, action) => {
      state.currentTask = action.payload;
    },
    clearError: (state) => {
      state.error = null;
    },
    addTaskFromWebSocket: (state, action) => {
      // Add task received from WebSocket
      const exists = state.tasks.find((task) => task.id === action.payload.id);
      if (!exists) {
        state.tasks.unshift(action.payload);
      }
    },
    updateTaskFromWebSocket: (state, action) => {
      // Update task received from WebSocket
      const index = state.tasks.findIndex((task) => task.id === action.payload.id);
      if (index !== -1) {
        state.tasks[index] = action.payload;
      }
    },
  },
  extraReducers: (builder) => {
    builder
      // Fetch tasks
      .addCase(fetchTasks.pending, (state) => {
        state.loading = true;
        state.error = null;
      })
      .addCase(fetchTasks.fulfilled, (state, action) => {
        state.loading = false;
        state.tasks = action.payload;
      })
      .addCase(fetchTasks.rejected, (state, action) => {
        state.loading = false;
        state.error = action.payload;
      })
      // Create task
      .addCase(createTask.pending, (state) => {
        state.loading = true;
        state.error = null;
      })
      .addCase(createTask.fulfilled, (state, action) => {
        state.loading = false;
        state.tasks.unshift(action.payload);
      })
      .addCase(createTask.rejected, (state, action) => {
        state.loading = false;
        state.error = action.payload;
      })
      // Update task
      .addCase(updateTask.pending, (state) => {
        state.loading = true;
        state.error = null;
      })
      .addCase(updateTask.fulfilled, (state, action) => {
        state.loading = false;
        const index = state.tasks.findIndex((task) => task.id === action.payload.id);
        if (index !== -1) {
          state.tasks[index] = action.payload;
        }
        if (state.currentTask?.id === action.payload.id) {
          state.currentTask = action.payload;
        }
      })
      .addCase(updateTask.rejected, (state, action) => {
        state.loading = false;
        state.error = action.payload;
      })
      // Delete task
      .addCase(deleteTask.pending, (state) => {
        state.loading = true;
        state.error = null;
      })
      .addCase(deleteTask.fulfilled, (state, action) => {
        state.loading = false;
        state.tasks = state.tasks.filter((task) => task.id !== action.payload);
        if (state.currentTask?.id === action.payload) {
          state.currentTask = null;
        }
      })
      .addCase(deleteTask.rejected, (state, action) => {
        state.loading = false;
        state.error = action.payload;
      });
  },
});

export const { 
  setFilter, 
  setCurrentTask, 
  clearError,
  addTaskFromWebSocket,
  updateTaskFromWebSocket,
} = taskSlice.actions;

export default taskSlice.reducer;
