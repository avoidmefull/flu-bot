import { FC } from 'react';
import { classNames } from 'shared/lib/classNames/classNames';
import cls from './TasksPage.module.scss';

interface TasksPageProps {
    className?: string;
}

export const TasksPage: FC<TasksPageProps> = ({ className }) => {
    return (
        <div className={classNames(cls.TasksPage, {}, [className])}>
            <div className={cls.Content}>
               
            </div>
            
            <div className={cls.NavbarPlaceholder}></div>
        </div>
    );
};

export default TasksPage;