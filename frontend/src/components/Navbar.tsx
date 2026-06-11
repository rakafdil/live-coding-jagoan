import type React from "react";
import { Link } from "react-router-dom";

export const Navbar: React.FC = () => {
  return (
    <nav className="border-b border-gray-200 bg-white">
      <div className="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
        <Link
          to="/"
          className="text-lg font-semibold tracking-wide text-gray-800"
        >
          JagoanHosting
        </Link>

        <div className="flex items-center gap-3">
          <Link
            to="/auth?mode=login"
            className="text-xs font-semibold px-4 py-2 tracking-widest hover:bg-gray-100 transition-colors"
          >
            Website
          </Link>
          <Link
            to="/auth?mode=register"
            className=" text-xs font-semibold px-4 py-2 tracking-widest hover:bg-gray-100 transition-colors"
          >
            Hosting
          </Link>
          <Link
            to="/auth?mode=login"
            className="text-xs font-semibold px-4 py-2 tracking-widest hover:bg-gray-100 transition-colors"
          >
            Domain
          </Link>
          <Link
            to="/auth?mode=register"
            className=" text-xs font-semibold px-4 py-2 tracking-widest hover:bg-gray-100 transition-colors"
          >
            VPS
          </Link>
          <Link
            to="/auth?mode=login"
            className="text-xs font-semibold px-4 py-2 tracking-widest hover:bg-gray-100 transition-colors"
          >
            Email
          </Link>
          <Link
            to="/auth?mode=register"
            className=" text-xs font-semibold px-4 py-2 tracking-widest hover:bg-gray-100 transition-colors"
          >
            Add-on
          </Link>
        </div>
        <Link
          to="/"
          className="text-xs font-semibold tracking-wide text-gray-800 border border-black py-2 px-4 rounded-full"
        >
          Login
        </Link>
      </div>
    </nav>
  );
};
