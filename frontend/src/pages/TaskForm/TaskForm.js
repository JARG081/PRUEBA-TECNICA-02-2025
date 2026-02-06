import React, { useState } from 'react';
import { useDispatch, useSelector } from 'react-redux';
import { useNavigate } from 'react-router-dom';
import { createTask } from '../../store/slices/taskSlice';
import Navbar from '../../components/Navbar/Navbar';
import Input from '../../components/Input/Input';
import Select from '../../components/Select/Select';
import Button from '../../components/Button/Button';
import { notify } from '../../components/Notification/Notification';
import './TaskForm.css';

const TaskForm = () => {
  const dispatch = useDispatch();
  const navigate = useNavigate();
  const { loading } = useSelector((state) => state.tasks);

  const [formData, setFormData] = useState({
    title: '',
    description: '',
    status: 'pending',
  });

  const [formErrors, setFormErrors] = useState({});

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

    const result = await dispatch(createTask(formData));

    if (result.type === 'tasks/createTask/fulfilled') {
      notify.success('Tarea creada');
      navigate('/tasks');
    } else {
      notify.error('Error al crear');
    }
  };

  const handleCancel = () => {
    navigate('/tasks');
  };

  return (
    <>
      <Navbar />
      <div className="container">
        <div className="form-container">
          <h2>Crear Nueva Tarea</h2>
          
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
              <Button type="submit" variant="primary" loading={loading}>
                Crear Tarea
              </Button>
            </div>
          </form>
        </div>
      </div>
    </>
  );
};

export default TaskForm;
