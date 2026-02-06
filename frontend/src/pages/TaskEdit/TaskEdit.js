import React, { useState, useEffect, useRef } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { useNavigate, useParams } from 'react-router-dom';
import { updateTask, setCurrentTask, deleteTask } from '../../store/slices/taskSlice';
import Navbar from '../../components/Navbar/Navbar';
import Input from '../../components/Input/Input';
import Select from '../../components/Select/Select';
import Button from '../../components/Button/Button';
import Loader from '../../components/Loader/Loader';
import { notify } from '../../components/Notification/Notification';
import '../TaskForm/TaskForm.css';

const TaskEdit = () => {
  const dispatch = useDispatch();
  const navigate = useNavigate();
  const { id } = useParams();
  const { tasks, loading } = useSelector((state) => state.tasks);

  const [formData, setFormData] = useState(null);
  const [formErrors, setFormErrors] = useState({});
  const isDeletingRef = useRef(false);

  useEffect(() => {
    const task = tasks.find((t) => t.id === parseInt(id));
    if (task) {
      setFormData({
        title: task.title,
        description: task.description || '',
        status: task.status,
      });
      dispatch(setCurrentTask(task));
    } else {
      if (!isDeletingRef.current && tasks.length > 0) {
        notify.error('Tarea no encontrada');
      }
      navigate('/tasks');
    }
  }, [id, tasks, dispatch, navigate]);

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData((prev) => ({
      ...prev,
      [name]: value,
    }));
    // Clear field error on change
    if (formErrors[name]) {
      setFormErrors((prev) => ({
        ...prev,
        [name]: '',
      }));
    }
  };

  const validateForm = () => {
    const errors = {};

    if (!formData.title.trim()) {
      errors.title = 'El título es requerido';
    }

    setFormErrors(errors);
    return Object.keys(errors).length === 0;
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    if (!validateForm()) {
      return;
    }

    const result = await dispatch(updateTask({ id: parseInt(id), data: formData }));

    if (result.type === 'tasks/updateTask/fulfilled') {
      notify.success('Tarea actualizada');
      navigate('/tasks');
    } else {
      notify.error('Error al actualizar');
    }
  };

  const handleCancel = () => {
    navigate('/tasks');
  };

  const handleDelete = async () => {
    const confirmed = window.confirm('Esta accion eliminara la tarea. ¿Deseas continuar?');
    if (!confirmed) {
      return;
    }

    isDeletingRef.current = true;

    const result = await dispatch(deleteTask(parseInt(id)));

    if (result.type === 'tasks/deleteTask/fulfilled') {
      notify.success('Tarea eliminada');
      navigate('/tasks');
    } else {
      isDeletingRef.current = false;
      notify.error('Error al eliminar');
    }
  };

  if (!formData) {
    return (
      <>
        <Navbar />
        <div className="container">
          <Loader />
        </div>
      </>
    );
  }

  return (
    <>
      <Navbar />
      <div className="container">
        <div className="form-container">
          <h2>Editar Tarea</h2>
          
          <form onSubmit={handleSubmit}>
            <Input
              label="Título"
              type="text"
              name="title"
              value={formData.title}
              onChange={handleChange}
              error={formErrors.title}
              placeholder="Ingresa el título de la tarea"
              required
            />

            <div className="form-group">
              <label className="form-label">Descripción</label>
              <textarea
                name="description"
                className="form-control"
                value={formData.description}
                onChange={handleChange}
                placeholder="Ingresa la descripción de la tarea (opcional)"
                rows="4"
              />
            </div>

            <Select
              label="Estado"
              name="status"
              value={formData.status}
              onChange={handleChange}
              options={[
                { value: 'pending', label: 'Pendiente' },
                { value: 'in_progress', label: 'En Progreso' },
                { value: 'done', label: 'Completada' },
              ]}
              required
            />

            <div className="form-actions">
              <Button type="button" variant="secondary" onClick={handleCancel}>
                Cancelar
              </Button>
              <Button type="button" variant="danger" onClick={handleDelete}>
                Eliminar Tarea
              </Button>
              <Button type="submit" variant="success" loading={loading}>
                Actualizar Tarea
              </Button>
            </div>
          </form>
        </div>
      </div>
    </>
  );
};

export default TaskEdit;
