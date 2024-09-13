declare module "*.scss" {
    interface IClassNames {
        [className: string]: string;
    }
    const classNames: IClassNames;
    export = classNames;
}

declare module "*.png";
declare module "*.jpg";
declare module "*.jpeg";
declare module "*.gif";
declare module "*.svg" {
    import React from "react";
    const SVG: React.VFC<React.SVGProps<SVGSVGElement>>;
    export default SVG;
}

declare module "*.json" {
    const value: any;
    export default value;
}

declare module "vanta/dist/vanta.topology.min" {
    const VANTA: any;
    export default VANTA;
}

declare const __IS_DEV__: boolean;
declare const API_HOST: string;
