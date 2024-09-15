import React, { ReactNode, useRef } from "react";
import { Alert } from "widgets/Alert";
import { NotificationContext } from "./NotificationContext";

interface NotificationProviderProps {
    children: ReactNode;
}

export const NotificationProvider: React.FC<NotificationProviderProps> = ({
    children,
}) => {
    const alertRef = useRef<any>(null);

    const addNotification = (
        message: string,
        type: "success" | "error" = "success"
    ) => {
        if (alertRef.current) {
            alertRef.current.addNotificationToQueue(message, type);
        }
    };

    return (
        <NotificationContext.Provider value={{ addNotification }}>
            {children}
            <Alert ref={alertRef} />
        </NotificationContext.Provider>
    );
};
