import React, { useEffect, useState } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { useNavigate } from 'react-router-dom';
import { fetchTasks, setFilter, addTaskFromWebSocket, updateTaskFromWebSocket } from '../../store/slices/taskSlice';
import Navbar from '../../components/Navbar/Navbar';
import Button from '../../components/Button/Button';
import Select from '../../components/Select/Select';
import Loader from '../../components/Loader/Loader';
import { wsService } from '../../services/websocketService';
import { notify } from '../../components/Notification/Notification';
import './TaskList.css';

const TaskList = () => {
  const dispatch = useDispatch();
  const navigate = useNavigate();
  const { tasks, loading } = useSelector((state) => state.tasks);
  const { user } = useSelector((state) => state.auth);

  const [localFilter, setLocalFilter] = useState('all');

  useEffect(() => {
    const filterValue = localFilter === 'all' ? null : localFilter;
    dispatch(fetchTasks(filterValue));
  }, [dispatch, localFilter]);

  useEffect(() => {
    // Connect WebSocket
    if (user?.id) {
      wsService.connect(user.id);

      const handleWebSocketMessage = (data) => {
        if (data.type === 'task_created') {
          dispatch(addTaskFromWebSocket(data.task));
          notify.info('Nueva tarea creada');
        } else if (data.type === 'task_updated') {
          dispatch(updateTaskFromWebSocket(data.task));
          notify.info('Tarea actualizada');
        }
      };

      wsService.addListener(handleWebSocketMessage);

      return () => {
        wsService.removeListener(handleWebSocketMessage);
        wsService.disconnect();
      };
    }
  }, [user, dispatch]);

  const handleFilterChange = (e) => {
    const value = e.target.value;
    setLocalFilter(value);
    dispatch(setFilter(value));
  };

  const handleCreateTask = () => {
    navigate('/tasks/new');
  };

  const handleEditTask = (taskId) => {
    navigate(`/tasks/edit/${taskId}`);
  };


  const getStatusBadgeClass = (status) => {
    switch (status) {
      case 'pending':
        return 'badge-warning';
      case 'in_progress':
        return 'badge-info';
      case 'done':
        return 'badge-success';
      default:
        return 'badge-default';
    }
  };

  const getStatusLabel = (status) => {
    switch (status) {
      case 'in_progress':
        return 'En Progreso';
      case 'pending':
        return 'Pendiente';
      case 'done':
        return 'Completada';
      default:
        return status;
    }
  };

  return (
    <>
      <Navbar />
      <div className="container">
        <div className="task-list-header">
          <h2>Mis Tareas</h2>
          <Button variant="primary" onClick={handleCreateTask}>
            Crear Tarea
          </Button>
        </div>

        <div className="task-list-filters">
          <Select
            label="Filtrar por Estado"
            value={localFilter}
            onChange={handleFilterChange}
            options={[
              { value: 'all', label: 'Todas las Tareas' },
              { value: 'pending', label: 'Pendiente' },
              { value: 'in_progress', label: 'En Progreso' },
              { value: 'done', label: 'Completada' },
            ]}
          />
        </div>

        {loading ? (
          <Loader />
        ) : tasks.length === 0 ? (
          <div className="empty-state">
            <p>No se encontraron tareas. ¡Crea tu primera tarea!</p>
          </div>
        ) : (
          <div className="task-grid">
            {tasks.map((task) => (
              <div key={task.id} className="task-card" onClick={() => handleEditTask(task.id)}>
                <div className="task-card-header">
                  <h3 className="task-title">{task.title}</h3>
                  <span className={`badge ${getStatusBadgeClass(task.status)}`}>
                    {getStatusLabel(task.status)}
                  </span>
                </div>
                {task.description && (
                  <p className="task-description">{task.description}</p>
                )}
                <div className="task-card-footer">
                  <small>Creada: {new Date(task.created_at).toLocaleDateString()}</small>
                  <Button
                    variant="secondary"
                    onClick={(e) => {
                      e.stopPropagation();
                      handleEditTask(task.id);
                    }}
                  >
                    Editar
                  </Button>
                </div>
              </div>
            ))}
          </div>
        )}
      </div>
    </>
  );
};

export default TaskList;
