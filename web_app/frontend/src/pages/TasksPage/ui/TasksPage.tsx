import React, { useEffect, useState, useRef } from "react";
import { useDispatch, useSelector } from "react-redux";
import { classNames } from "shared/lib/classNames/classNames";
import cls from "./TasksPage.module.scss";
import { Task } from "widgets/Task";
import { Navbar } from "widgets/Navbar";
import { getTasks, startTheTask, claimTheTask } from "./fetch";
import { userActions } from "entities/User/model/slice/userSlice";
import { Task as TaskType } from "entities/User/model/types/userSchema";
import { PageLoader } from "pages/PageLoader";
import { getUserToken } from "entities/User/model/selectors/getUserToken/getUserToken";
import { useNotification } from "app/providers/NotificationProvider";

interface TasksPageProps {
    className?: string;
}

const TasksPage: React.FC<TasksPageProps> = ({ className }) => {
    const dispatch = useDispatch();
    const userToken =
        useSelector(getUserToken) || localStorage.getItem("userToken");
    const tasks = useSelector((state: any) => state.user.user.tasks);
    const [loading, setLoading] = useState<boolean>(true);
    const { addNotification } = useNotification();

    useEffect(() => {
        if (window.Telegram?.WebApp) {
            window.Telegram.WebApp.expand();
        }
    }, []);

    useEffect(() => {
        const fetchTasks = async () => {
            try {
                const response = await getTasks(userToken);
                const formattedTasks = response.tasks.map((task: any) => {
                    let progressTarget = null;
                    let socialSubscription = null;

                    if (task.progress_target) {
                        progressTarget = {
                            target: task.progress_target.target,
                            progress: task.progress_target.progress,
                        };
                    }

                    if (task.social_subscription) {
                        socialSubscription = {
                            url: task.social_subscription.url,
                            openInTelegram:
                                task.social_subscription.open_in_telegram,
                        };
                    }

                    return {
                        id: task.id,
                        title: task.title,
                        description: task.description,
                        icon: task.icon,
                        reward: task.reward,
                        kind: task.kind,
                        type: task.type,
                        status: task.status,
                        hidden: task.hidden,
                        progressTarget: progressTarget,
                        socialSubscription: socialSubscription,
                    };
                });

                dispatch(userActions.setUserTasks(formattedTasks));
                dispatch(userActions.sortTasks());
            } catch (error) {
                console.error("Error fetching tasks: ", error);
            } finally {
                setLoading(false);
            }
        };

        fetchTasks();
    }, [dispatch, userToken]);

    const handleTaskClick = async (task: TaskType) => {
        let progressTarget = null;
        let socialSubscription = null;

        if (task.status === "NOT_STARTED") {
            try {
                const response = await startTheTask(userToken, task.id);

                if (response.task.progress_target) {
                    progressTarget = {
                        target: response.task.progress_target.target,
                        progress: response.task.progress_target.progress,
                    };
                }

                if (response.task.social_subscription) {
                    socialSubscription = {
                        url: response.task.social_subscription.url,
                        openInTelegram:
                            response.task.social_subscription.open_in_telegram,
                    };
                }

                const updatedTask: TaskType = {
                    id: response.task.id,
                    title: response.task.title,
                    description: response.task.description,
                    icon: response.task.icon,
                    reward: response.task.reward,
                    kind: response.task.kind,
                    type: response.task.type,
                    status: response.task.status,
                    hidden: response.task.hidden,
                    progressTarget: progressTarget,
                    socialSubscription: socialSubscription,
                };

                console.log(`Task started: ${task.title}`, updatedTask);

                dispatch(userActions.updateTaskById(updatedTask));

                const tg = window.Telegram.WebApp;
                if (
                    task.kind === "INITIAL" &&
                    task.socialSubscription.openInTelegram
                ) {
                    tg.openTelegramLink(task.socialSubscription.url);
                } else {
                    tg.openLink(task.socialSubscription.url);
                }
            } catch (error) {
                console.error(`Error starting task: ${task.title}`, error);
            }
        } else if (task.status === "READY_FOR_CLAIM") {
            try {
                const response = await claimTheTask(userToken, task.id);

                if (response.task.progress_target) {
                    progressTarget = {
                        target: response.task.progress_target.target,
                        progress: response.task.progress_target.progress,
                    };
                }

                if (response.task.social_subscription) {
                    socialSubscription = {
                        url: response.task.social_subscription.url,
                        openInTelegram:
                            response.task.social_subscription.open_in_telegram,
                    };
                }

                const updatedTask: TaskType = {
                    id: response.task.id,
                    title: response.task.title,
                    description: response.task.description,
                    icon: response.task.icon,
                    reward: response.task.reward,
                    kind: response.task.kind,
                    type: response.task.type,
                    status: response.task.status,
                    hidden: response.task.hidden,
                    progressTarget: progressTarget,
                    socialSubscription: socialSubscription,
                };

                console.log(`Task claimed: ${task.title}`);

                dispatch(userActions.updateTaskById(updatedTask));
                dispatch(userActions.sortTasks());

                addNotification(
                    `You got +${updatedTask.reward} Flu Points!`,
                    "success"
                );
            } catch (error) {
                console.error(`Error claiming task: ${task.title}`, error);
            }
        }
    };

    if (loading) {
        return <PageLoader className={cls.PageLoader} />;
    }

    return (
        <div className={classNames(cls.TasksPage, {}, [className])}>
            <div className={cls.TasksPageContent}>
                <h1 className={cls.Title}>Tasks</h1>
                <p className={cls.Description}>
                    We’ll reward you immediately with points after each task
                    completion.
                </p>
                <div className={cls.TaskList}>
                    {tasks.map((task: TaskType, index: number) => (
                        <Task
                            key={index}
                            title={task.title}
                            points={task.reward}
                            buttonText={
                                task.status === "NOT_STARTED"
                                    ? "Start"
                                    : "Claim"
                            }
                            iconUrl={task.icon}
                            onClick={() => handleTaskClick(task)}
                            isDisabled={
                                (task.kind === "ONGOING" &&
                                    task.status !== "READY_FOR_CLAIM") ||
                                task.status === "FINISHED"
                            }
                            progressTarget={task.progressTarget}
                            isClaimButton={task.status === "READY_FOR_CLAIM"}
                            isInitialStarted={
                                task.kind === "INITIAL" &&
                                task.status === "STARTED"
                            }
                            isFinished={task.status === "FINISHED"}
                            socialSubscription={task?.socialSubscription}
                        />
                    ))}
                </div>
            </div>
            <Navbar className={cls.NavbarPlaceholder}></Navbar>
        </div>
    );
};

export default TasksPage;
