import "./styles/index.scss";
import { Suspense, useEffect, useState } from "react";
import { useTheme } from "./providers/ThemeProviders/index";
import { classNames } from "shared/lib/classNames/classNames";
import { AppRouter } from "./providers/router";
import { ScreenOrientationError } from "widgets/ScreenOrientationError";
import { useAxiosUnauthorized } from "./providers/FetchErrorsProvider";
import { UnautorizedError } from "widgets/UnautorizedError";
import { TonConnectUIProvider } from "@tonconnect/ui-react";
import settings from "@settings";
import { Buffer } from "buffer";

export const App = () => {
  const { theme } = useTheme();
  const [isPortrait, setIsPortrait] = useState(true);
  const isUnauthorized = useAxiosUnauthorized();

  useEffect(() => {
    const handleOrientationChange = () => {
      const viewportHeight = window.innerHeight;
      const viewportWidth = window.innerWidth;

      if (viewportWidth > viewportHeight) {
        setIsPortrait(false);
      } else {
        setIsPortrait(true);
      }
    };

    window.addEventListener("resize", handleOrientationChange);
    handleOrientationChange();
    return () => window.removeEventListener("resize", handleOrientationChange);
  }, []);

  useEffect(() => {
    if (window.Telegram?.WebApp) {
      window.Telegram.WebApp.setHeaderColor("#000000");
      window.Telegram.WebApp.expand();
    }
  }, []);

  window.Buffer = Buffer;

  if (!isPortrait) {
    return <ScreenOrientationError />;
  }

  if (isUnauthorized) {
    return <UnautorizedError />;
  }
  return (
    <div className={classNames("app", {}, [theme])}>
      <TonConnectUIProvider
        manifestUrl={`${settings.API_HOST}/wallet/manifest`}
      >
        <Suspense fallback="">
          <div className="content-page">
            <AppRouter />
          </div>
        </Suspense>
      </TonConnectUIProvider>
    </div>
  );
};
